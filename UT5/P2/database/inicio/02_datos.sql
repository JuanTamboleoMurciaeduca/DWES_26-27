INSERT INTO
    planetas (id, nombre)
VALUES
    (1, 'Tatooine'),
    (2, 'Naboo'),
    (3, 'Hoth');

INSERT INTO
    facciones (id, nombre)
VALUES
    (1, 'Alianza Rebelde '),
    (2, 'Gremio de Exploración');

INSERT INTO
    naves (id, nombre)
VALUES
    (1, 'Halcón Milenario '),
    (2, 'Ala de reconocimiento '),
    (3, 'Transbordador Aurek');

INSERT INTO
    personajes (id, nombre)
VALUES
    (1, 'Leia Organa'),
    (2, 'Luke Skywalker'),
    (3, 'Han Solo'),
    (4, 'R2-D2');

INSERT INTO
    bases (id, nombre, planeta_id)
VALUES
    (1, 'Mos Eisley', 1),
    (2, 'Theed', 2),
    (3, 'Refugio Boreal', 3);

INSERT INTO
    expediciones (
        id,
        nombre,
        fecha_salida,
        base_id,
        faccion_id,
        nave_id
    )
VALUES
    (
        1,
        'Cartografía de los cañones',
        '2186-04-04',
        1,
        1,
        1
    ),
    (
        2,
        'Inventario de rutas de Theed',
        '2186-04-06',
        2,
        2,
        2
    ),
    (3, 'Balizas del desierto', '2186-04-07', 1, 2, 2);

INSERT INTO
    participaciones (expedicion_id, personaje_id, cometido)
VALUES
    (1, 1, 'Coordinación'),
    (1, 3, 'Pilotaje'),
    (2, 2, 'Cartografía'),
    (2, 4, 'Registro de datos'),
    (3, 3, 'Navegación'),
    (3, 4, 'Señalización');