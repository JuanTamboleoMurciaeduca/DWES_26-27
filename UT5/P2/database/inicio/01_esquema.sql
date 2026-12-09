CREATE TABLE
    IF NOT EXISTS planetas (
        id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY CHECK (id > 0),
        nombre VARCHAR(80) NOT NULL
    );

CREATE TABLE
    IF NOT EXISTS bases (
        id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY CHECK (id > 0),
        nombre VARCHAR(80) NOT NULL,
        planeta_id INTEGER NOT NULL,
        CONSTRAINT fk_planeta FOREIGN KEY (planeta_id) REFERENCES planetas (id)
    );

CREATE TABLE
    IF NOT EXISTS facciones (
        id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY CHECK (id > 0),
        nombre VARCHAR(80) NOT NULL
    );

CREATE TABLE
    IF NOT EXISTS naves (
        id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY CHECK (id > 0),
        nombre VARCHAR(80) NOT NULL
    );

CREATE TABLE
    IF NOT EXISTS personajes (
        id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY CHECK (id > 0),
        nombre VARCHAR(80) NOT NULL
    );

CREATE TABLE
    IF NOT EXISTS expediciones (
        id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY CHECK (id > 0),
        nombre VARCHAR(80) NOT NULL,
        fecha_salida DATE NOT NULL,
        base_id INTEGER NOT NULL,
        faccion_id INTEGER NOT NULL,
        nave_id INTEGER NOT NULL,
        CONSTRAINT fk_base FOREIGN KEY (base_id) REFERENCES bases (id),
        CONSTRAINT fk_faccion FOREIGN KEY (faccion_id) REFERENCES facciones (id),
        CONSTRAINT fk_nave FOREIGN KEY (nave_id) REFERENCES naves (id)
    );

CREATE TABLE
    IF NOT EXISTS participaciones (
        expedicion_id INTEGER NOT NULL,
        personaje_id INTEGER NOT NULL,
        cometido VARCHAR(80) NOT NULL,
        CONSTRAINT pk_participaciones PRIMARY KEY (expedicion_id, personaje_id),
        CONSTRAINT fk_expedicion FOREIGN KEY (expedicion_id) REFERENCES expediciones (id),
        CONSTRAINT fk_personaje FOREIGN KEY (personaje_id) REFERENCES personajes (id)
    );