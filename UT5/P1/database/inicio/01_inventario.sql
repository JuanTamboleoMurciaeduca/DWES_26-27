-- TODO 01. Crear las tablas categorias, ubicaciones y equipos según el enunciado.
CREATE TABLE
    IF NOT EXISTS categorias (
        codigo TEXT PRIMARY KEY CHECK (btrim (codigo) <> ''),
        nombre TEXT NOT NULL CHECK (btrim (nombre) <> '')
    );

CREATE TABLE
    IF NOT EXISTS ubicaciones (
        id INTEGER PRIMARY KEY CHECK (id > 0),
        nombre TEXT NOT NULL CHECK (btrim (nombre) <> '')
    );

CREATE TABLE
    IF NOT EXISTS equipos (
        id INTEGER PRIMARY KEY CHECK (id > 0),
        nombre TEXT NOT NULL CHECK (btrim (nombre) <> ''),
        observaciones TEXT NOT NULL CHECK (btrim (observaciones) <> ''),
        categoria_codigo TEXT NOT NULL,
        ubicacion_id INTEGER NOT NULL,
        CONSTRAINT fk_categorias FOREIGN KEY (categoria_codigo) REFERENCES categorias (codigo),
        CONSTRAINT fk_ubicaciones FOREIGN KEY (ubicacion_id) REFERENCES ubicaciones (id)
    );

-- TODO 02. Insertar las categorías, las ubicaciones y los equipos indicados en el enunciado.
INSERT INTO
    categorias (codigo, nombre)
VALUES
    ('audio', 'Audio'),
    ('proyeccion', 'Proyección'),
    ('informatica', 'Informática');

INSERT INTO
    ubicaciones (id, nombre)
VALUES
    (1, 'Armario A1'),
    (2, 'Aula 2.4');

INSERT INTO
    equipos (
        id,
        nombre,
        observaciones,
        categoria_codigo,
        ubicacion_id
    )
VALUES
    (
        7,
        'Altavoz portátl',
        'Revisar el cable de carga',
        'audio',
        1
    ),
    (
        12,
        'Micrófono de mano',
        'Cambias las pilas de repuesto',
        'audio',
        1
    ),
    (
        21,
        'Proyector del aula',
        'Limpiar el filtro',
        'proyeccion',
        2
    );