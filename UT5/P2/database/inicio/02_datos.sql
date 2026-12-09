INSERT INTO
    planetas (nombre)
VALUES
    ('Tatooine'),
    ('Naboo'),
    ('Hoth');

INSERT INTO
    facciones (nombre)
VALUES
    ('Alianza Rebelde'),
    ('Gremio de Exploración');

INSERT INTO
    naves (nombre)
VALUES
    ('Halcón Milenario'),
    ('Ala de reconocimiento'),
    ('Transbordador Aurek');

INSERT INTO
    personajes (nombre)
VALUES
    ('Leia Organa'),
    ('Luke Skywalker'),
    ('Han Solo'),
    ('R2-D2');

INSERT INTO
    bases (nombre, planeta_id)
VALUES
    ('Mos Eisley', 1),
    ('Theed', 2),
    ('Refugio Boreal', 3);

INSERT INTO
    expediciones (
        nombre,
        fecha_salida,
        base_id,
        faccion_id,
        nave_id
    )
VALUES
    (
        'Cartografía de los cañones',
        '2186-04-04',
        1,
        1,
        1
    ),
    (
        'Inventario de rutas de Theed',
        '2186-04-06',
        2,
        2,
        2
    ),
    ('Balizas del desierto', '2186-04-07', 1, 2, 2);

INSERT INTO
    participaciones (expedicion_id, personaje_id, cometido)
VALUES
    (1, 1, 'Coordinación'),
    (1, 3, 'Pilotaje'),
    (2, 2, 'Cartografía'),
    (2, 4, 'Registro de datos'),
    (3, 3, 'Navegación'),
    (3, 4, 'Señalización');
