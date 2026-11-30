/* Textos del panel en español e inglés.
   El idioma sale del navegador (español, catalán, gallego o euskera → español;
   cualquier otro → inglés) y se puede cambiar con el selector ES/EN. */
'use strict';

const MESSAGES = {
    es: {
        title: 'Terraria LXC',
        tagline: 'Tus mundos, cada uno en su contenedor.',
        language: 'Idioma',
        sumOnline: 'En línea', sumWorlds: 'Mundos', sumHost: 'Dirección',
        newWorld: 'Nuevo mundo',
        worldName: 'Nombre del mundo', worldNamePh: 'La Cueva de Iker',
        id: 'Identificador', idPh: 'la-cueva-de-iker',
        idHelp: 'Nombre del contenedor. Minúsculas, números y guiones.',
        size: 'Tamaño', size1: 'Pequeño', size2: 'Mediano', size3: 'Grande',
        difficulty: 'Dificultad', diff0: 'Clásico', diff1: 'Experto', diff2: 'Maestro', diff3: 'Viaje',
        players: 'Jugadores', seed: 'Semilla', seedPh: 'Aleatoria', optional: 'opcional',
        password: 'Contraseña', passwordPh: 'Sin contraseña',
        create: 'Crear mundo', creating: 'Creando…',
        yourWorlds: 'Tus mundos', loading: 'Cargando…',
        copy: 'Copiar', start: 'Encender', stop: 'Apagar', restart: 'Reiniciar',
        console: 'Consola', delete: 'Borrar', close: 'Cerrar', cancel: 'Cancelar', send: 'Enviar',
        cmdSave: 'Guardar mundo', cmdPlaying: 'Ver jugadores', cmdDawn: 'Hacer de día',
        command: 'Comando', commandPh: 'Escribe un comando, por ejemplo: say Hola a todos',
        deleteText: 'Se borrarán el contenedor y el mundo guardado. No se puede deshacer.',
        deleteConfirm: 'Borrar mundo',
        deleteTitle: (w) => `¿Borrar «${w}»?`,
        consoleTitle: (w) => `Consola de ${w}`,
        consoleEmpty: '(vacío)',

        stateCreating: 'Creando…', stateStarting: 'Generando mundo…', stateOnline: 'En línea',
        stateOffline: 'Apagado', stateBusy: 'Ocupado…', stateError: 'Error', stateMissing: 'Sin contenedor',
        noteCreating: 'Preparando el contenedor y copiando el servidor. Tarda uno o dos minutos.',
        noteStarting: 'El servidor está generando o cargando el mundo. Aparecerá en línea en cuanto acepte jugadores.',
        noteError: 'La creación falló. Abre la consola para ver el motivo.',
        noteMissing: 'El contenedor ya no existe en LXD. Borra este mundo para liberar el puerto.',

        container: (n) => `Contenedor ${n}`,
        playersCount: (n) => `${n} jugadores`,
        withPassword: 'con contraseña', withoutPassword: 'sin contraseña',
        seedValue: (s) => `semilla «${s}»`,
        ramMB: (n) => `${n} MB de RAM`, ramGB: (n) => `${n} GB de RAM`,

        emptyTitle: 'Aún no hay mundos',
        emptyText: 'Crea el primero con el formulario. Cada mundo va en su propio contenedor.',
        noServer: 'No hay respuesta del servidor. ¿Está Apache encendido?',
        copied: 'Dirección copiada. Pégala en «Unirse por IP».',
        addressIs: (a) => `Dirección: ${a}`,
        doneStart: (w) => `${w} encendido. El mundo tardará unos segundos en cargar.`,
        doneStop: (w) => `${w} apagado. El mundo se ha guardado.`,
        doneRestart: (w) => `${w} reiniciado.`,
        doneDelete: (w) => `${w} borrado.`,
        doneCreate: (w) => `Creando «${w}». Aparecerá en línea en un par de minutos.`,

        errWorld: 'El nombre del mundo admite letras, números, espacios, guiones y puntos (máximo 32).',
        errId: 'El identificador debe tener de 3 a 24 caracteres, empezar por letra y no acabar en guion.',
        errIdTaken: 'Ya tienes un mundo con ese identificador.',
        errPlayers: 'El número de jugadores va de 1 a 32.',
        errSeed: 'La semilla admite letras, números, espacios, guiones y puntos.',
    },
    en: {
        title: 'Terraria LXC',
        tagline: 'Your worlds, each one in its own container.',
        language: 'Language',
        sumOnline: 'Online', sumWorlds: 'Worlds', sumHost: 'Address',
        newWorld: 'New world',
        worldName: 'World name', worldNamePh: 'The Deep Caves',
        id: 'ID', idPh: 'the-deep-caves',
        idHelp: 'Container name. Lowercase letters, numbers and hyphens.',
        size: 'Size', size1: 'Small', size2: 'Medium', size3: 'Large',
        difficulty: 'Difficulty', diff0: 'Classic', diff1: 'Expert', diff2: 'Master', diff3: 'Journey',
        players: 'Players', seed: 'Seed', seedPh: 'Random', optional: 'optional',
        password: 'Password', passwordPh: 'No password',
        create: 'Create world', creating: 'Creating…',
        yourWorlds: 'Your worlds', loading: 'Loading…',
        copy: 'Copy', start: 'Start', stop: 'Stop', restart: 'Restart',
        console: 'Console', delete: 'Delete', close: 'Close', cancel: 'Cancel', send: 'Send',
        cmdSave: 'Save world', cmdPlaying: 'List players', cmdDawn: 'Make it day',
        command: 'Command', commandPh: 'Type a command, for example: say Hello everyone',
        deleteText: 'The container and the saved world will be deleted. This cannot be undone.',
        deleteConfirm: 'Delete world',
        deleteTitle: (w) => `Delete “${w}”?`,
        consoleTitle: (w) => `${w} console`,
        consoleEmpty: '(empty)',

        stateCreating: 'Creating…', stateStarting: 'Generating world…', stateOnline: 'Online',
        stateOffline: 'Stopped', stateBusy: 'Busy…', stateError: 'Error', stateMissing: 'No container',
        noteCreating: 'Preparing the container and copying the server. This takes a minute or two.',
        noteStarting: 'The server is generating or loading the world. It will show as online once players can join.',
        noteError: 'Creation failed. Open the console to see why.',
        noteMissing: 'The container no longer exists in LXD. Delete this world to free its port.',

        container: (n) => `Container ${n}`,
        playersCount: (n) => `${n} players`,
        withPassword: 'password protected', withoutPassword: 'no password',
        seedValue: (s) => `seed “${s}”`,
        ramMB: (n) => `${n} MB of RAM`, ramGB: (n) => `${n} GB of RAM`,

        emptyTitle: 'No worlds yet',
        emptyText: 'Create the first one with the form. Each world runs in its own container.',
        noServer: 'The server is not responding. Is Apache running?',
        copied: 'Address copied. Paste it in “Join via IP”.',
        addressIs: (a) => `Address: ${a}`,
        doneStart: (w) => `${w} started. The world will take a few seconds to load.`,
        doneStop: (w) => `${w} stopped. The world has been saved.`,
        doneRestart: (w) => `${w} restarted.`,
        doneDelete: (w) => `${w} deleted.`,
        doneCreate: (w) => `Creating “${w}”. It will be online in a couple of minutes.`,

        errWorld: 'World names can use letters, numbers, spaces, hyphens and dots (32 max).',
        errId: 'The ID must be 3 to 24 characters, start with a letter and not end with a hyphen.',
        errIdTaken: 'You already have a world with that ID.',
        errPlayers: 'Players must be between 1 and 32.',
        errSeed: 'Seeds can use letters, numbers, spaces, hyphens and dots.',
    },
};

function detectLang() {
    try {
        const saved = localStorage.getItem('lang');
        if (saved in MESSAGES) return saved;
    } catch { /* almacenamiento no disponible */ }
    const spanishFamily = ['es', 'ca', 'gl', 'eu'];
    for (const l of navigator.languages || [navigator.language || 'en']) {
        const code = l.toLowerCase().split('-')[0];
        if (spanishFamily.includes(code)) return 'es';
        if (code === 'en') return 'en';
    }
    return 'en';
}

let LANG = detectLang();

/** Devuelve el texto de una clave; si es una función, le pasa los argumentos. */
function t(key, ...args) {
    const value = MESSAGES[LANG][key] ?? MESSAGES.es[key] ?? key;
    return typeof value === 'function' ? value(...args) : value;
}

/** Aplica el idioma a todos los textos fijos del HTML. */
function applyStatic(root = document) {
    document.documentElement.lang = LANG;
    for (const el of root.querySelectorAll('[data-i18n]')) el.textContent = t(el.dataset.i18n);
    for (const el of root.querySelectorAll('[data-i18n-placeholder]')) el.placeholder = t(el.dataset.i18nPlaceholder);
    for (const el of root.querySelectorAll('[data-i18n-aria]')) el.setAttribute('aria-label', t(el.dataset.i18nAria));
    for (const el of document.querySelectorAll('[data-lang]')) el.setAttribute('aria-pressed', String(el.dataset.lang === LANG));
}

function setLang(lang) {
    LANG = lang;
    try { localStorage.setItem('lang', lang); } catch { /* sin almacenamiento */ }
    applyStatic();
    document.dispatchEvent(new Event('langchange'));
}
