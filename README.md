# Terraria Container LXC

**English** | [Español](README.es.md)

**A web panel to create and manage Terraria servers, each one isolated in its own LXD container.**

**Quick start** (Ubuntu 22.04/24.04):

```bash
git clone https://github.com/ikeersf/terraria-lxc.git && cd terraria-lxc && sudo ./install.sh
```

Then open the address the installer prints and log in with the credentials it shows.

[![License: GPL-3.0](https://img.shields.io/badge/License-GPL%203.0-7c3aed?style=for-the-badge&logo=gnu)](LICENSE)
[![LXD](https://img.shields.io/badge/LXD-5.21+-0ea5e9?style=for-the-badge&logo=linuxcontainers&logoColor=white)](https://canonical.com/lxd)
[![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Ubuntu](https://img.shields.io/badge/Ubuntu-22.04%20%7C%2024.04-E95420?style=for-the-badge&logo=ubuntu&logoColor=white)](https://ubuntu.com)

![Terraria LXC panel](docs/panel-en.png)

## Features

- **Create a world in one click**: name, size, difficulty (Classic, Expert, Master or Journey), players, seed and password.
- **Every server runs in its own container** with RAM and CPU limits, so one world can't take down the others.
- **Ports are assigned automatically** (7777, 7778…) and the address is ready to copy.
- **Live status**: creating, generating world, online or stopped, plus the RAM each one uses.
- **Console in the browser**: see what the server is doing and send it commands (`save`, `playing`, `say`…).
- **Worlds are saved when a server stops**, and servers start again on their own after a reboot.
- **The panel is password protected**, and the web app has no direct access to LXD.
- **English or Spanish**: the panel follows the browser language and has an EN/ES switch.

## Installation

Requirements: **Ubuntu 22.04 or 24.04** (x86_64), physical or virtual, with internet access. Plan for about 2 GB of RAM per server.

```bash
git clone https://github.com/ikeersf/terraria-lxc.git
cd terraria-lxc
sudo ./install.sh
```

When it finishes, the installer prints the panel address, the username and the password. The password is also saved in `/root/terraria-lxc-credenciales.txt`.

The installer:

1. Installs Apache, the PHP version that ships with your Ubuntu (8.1 or 8.3), `jq`, `curl` and `unzip`.
2. Installs and initialises LXD if needed.
3. Copies the panel to `/opt/terraria-lxc` and the manager to `/usr/local/sbin/terraria-lxc`.
4. Allows Apache to run **only** the manager.
5. Creates the panel user.
6. Sets up a dedicated Apache site.
7. Downloads the Terraria server, so the first world is created quickly.

You can run it again at any time, including to update after a `git pull`. It keeps your settings, users and worlds.

To choose the credentials yourself:

```bash
sudo ADMIN_USER=iker ADMIN_PASS='a-long-password' ./install.sh
```

## Joining from the game

In Terraria, go to **Multiplayer → Join via IP** and enter the IP and port shown on the world card (for example `192.168.1.50:7777`).

The first time, the world takes a minute or two to generate. The card changes from *Generating world…* to *Online* once players can join.

To play from outside your network, forward ports `7777-7876/tcp` on your router to this machine.

## Configuration

Everything lives in `/etc/terraria-lxc/terraria-lxc.conf`:

| Option | Default | What it does |
|---|---|---|
| `TERRARIA_VERSION` | `1461` | Server version (1.4.6.1). It must match the players' game version. |
| `IMAGE` | `ubuntu:24.04` | Base image for the containers. |
| `PORT_MIN` / `PORT_MAX` | `7777` / `7876` | Range of ports to hand out. |
| `MAX_SERVERS` | `10` | Maximum number of worlds. |
| `MEMORY_LIMIT` / `CPU_LIMIT` | `2GiB` / `2` | Limits for each container. |
| `PUBLIC_HOST` | empty | IP or domain shown to players. Empty = the address you opened the panel with. |

When a new Terraria version comes out, change `TERRARIA_VERSION` and run `sudo terraria-lxc prepare`. New worlds will use that version.

## Command line

The panel uses the same manager you can run by hand:

```bash
sudo terraria-lxc list                  # list worlds as JSON
sudo terraria-lxc stop the-caves        # stop (and save) a world
sudo terraria-lxc start the-caves
sudo terraria-lxc console the-caves     # last lines of the console
sudo terraria-lxc send the-caves "say Hello"
sudo terraria-lxc delete the-caves
```

To attach to the real server console:

```bash
lxc exec tlxc-the-caves -- runuser -u terraria -- tmux -L terraria attach -t terraria
# To leave without stopping it: Ctrl+B, then D
```

Worlds are stored inside each container at `/opt/terraria/worlds/world.wld`. To make a copy:

```bash
lxc file pull tlxc-the-caves/opt/terraria/worlds/world.wld ./the-caves.wld
```

## How it works

```mermaid
flowchart LR
    U["Browser<br/>web panel"] -->|"JSON request"| A["Apache + PHP<br/>api.php"]
    A -->|"sudo, this program only"| G["Manager<br/>terraria-lxc"]
    G -->|"lxc"| L["LXD"]
    L --> C["Container tlxc-world<br/>systemd → tmux → Terraria"]
    J["Player<br/>Terraria"] -->|"IP:public port"| P["LXD proxy"]
    P -->|"port 7777"| C
```

Each piece has a single job:

| Piece | What it does |
|---|---|
| **Panel** (`web/index.html`, `web/assets/`) | Shows the form and the world cards. Checks the status every 4 seconds. |
| **API** (`web/api.php`) | Takes the browser's request and calls the manager. It never touches LXD. |
| **Manager** (`bin/terraria-lxc`) | Validates every field, hands out ports and talks to LXD. It's the only thing Apache can run as root. |
| **LXD** | Creates the containers and applies RAM and CPU limits. |
| **Container** (`container/setup.sh`) | Runs Terraria as a service: starts on boot, saves on shutdown, and keeps its console in tmux. |
| **LXD proxy** | Forwards the machine's public port (7777, 7778…) to port 7777 inside each container. |

What happens when you click **Create world**:

1. The browser sends the form data to `api.php`.
2. `api.php` passes it to the manager with `sudo`.
3. The manager validates it, reserves a free port and replies straight away. The rest happens in the background.
4. If needed, it downloads the Terraria server (only the first time; after that it's cached).
5. It creates the container, copies in the server and the world settings, and runs `setup.sh`.
6. It opens the public port with an LXD proxy.
7. Terraria generates the world. When it starts accepting players, the card switches to *Online*.

| Path in the repo | What it is |
|---|---|
| `install.sh` / `uninstall.sh` | Install and uninstall. |
| `bin/terraria-lxc` | The manager: creates, starts, stops, deletes and lists containers. |
| `container/setup.sh` | Runs inside every new container and sets Terraria up as a service. |
| `web/` | The panel: `index.html`, `assets/` and the `api.php` API. |
| `etc/terraria-lxc.conf` | Default settings. |

Each world's data (never exposed on the web) is kept in `/var/lib/terraria-lxc/servers/`, and the downloaded server in `/var/lib/terraria-lxc/cache/`.

### Security

- Apache can only run `terraria-lxc` through sudo, never `lxc` directly, and the manager validates every field.
- The manager only touches containers prefixed with `tlxc-`, so it can't affect other containers on the machine.
- The panel requires a username and password, and actions are protected against requests from other websites (CSRF).
- World passwords are never sent to the browser.

> Basic authentication travels unencrypted over HTTP. If you expose the panel to the internet, put it behind HTTPS (for example with `certbot --apache`).

## Troubleshooting

**Creation fails while copying files or setting up the service.** Open the world's console to read the log. Most often, the containers have no internet access:

```bash
lxc launch ubuntu:24.04 test && sleep 10 && lxc exec test -- ping -c2 archive.ubuntu.com; lxc delete -f test
```

If Docker is installed, its firewall blocks the LXD network. To fix it:

```bash
sudo iptables -I DOCKER-USER -i lxdbr0 -j ACCEPT
sudo iptables -I DOCKER-USER -o lxdbr0 -m conntrack --ctstate RELATED,ESTABLISHED -j ACCEPT
```

**"Could not download Terraria server".** The `TERRARIA_VERSION` you set doesn't exist. Check the current version on the [Terraria wiki](https://terraria.wiki.gg/wiki/Dedicated_Server).

**Players can't join.** Make sure their game version matches `TERRARIA_VERSION` and that the firewall allows the port (`sudo ufw allow 7777:7876/tcp`).

**"Apache is not allowed to run the manager".** Run `sudo ./install.sh` again.

## Uninstall

```bash
sudo ./uninstall.sh          # remove the panel, keep the worlds
sudo ./uninstall.sh --purge  # also delete every tlxc-* container and its data
```

## License

[GPL-3.0](LICENSE). Terraria is a trademark of Re-Logic. This project is not affiliated with Re-Logic; it downloads the official dedicated server from terraria.org.
