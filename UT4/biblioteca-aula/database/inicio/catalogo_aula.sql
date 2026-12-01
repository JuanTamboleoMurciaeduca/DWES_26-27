CREATE TABLE
    IF NOT EXISTS catalogo_aula (
        id integer PRIMARY KEY CHECK (id > 0),
        titulo text NOT NULL CHECK (btrim (titulo) <> '')
    );

INSERT INTO
    catalogo_aula (id, titulo)
VALUES
    (7, 'Dune'),
    (42, 'El hobbit'),
    (58, 'Solaris') ON CONFLICT (id) DO NOTHING;