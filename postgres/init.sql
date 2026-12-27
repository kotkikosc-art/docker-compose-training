CREATE TABLE person (
    id integer GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name varchar(100) NOT NULL
);

INSERT INTO person (name) VALUES ('Anna (PostgreSQL)'), ('Ivan (PostgreSQL)');
