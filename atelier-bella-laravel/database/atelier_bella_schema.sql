
DROP TABLE IF EXISTS "prima" CASCADE;
DROP TABLE IF EXISTS "potrosnja" CASCADE;
DROP TABLE IF EXISTS "poruke" CASCADE;
DROP TABLE IF EXISTS "placanja" CASCADE;
DROP TABLE IF EXISTS "rasporedi" CASCADE;
DROP TABLE IF EXISTS "zadaci" CASCADE;
DROP TABLE IF EXISTS "izmene_narudzbine" CASCADE;
DROP TABLE IF EXISTS "narudzbine" CASCADE;
DROP TABLE IF EXISTS "mere" CASCADE;
DROP TABLE IF EXISTS "klijenti" CASCADE;
DROP TABLE IF EXISTS "nabavke" CASCADE;
DROP TABLE IF EXISTS "materijali" CASCADE;
DROP TABLE IF EXISTS "dobavljaci" CASCADE;
DROP TABLE IF EXISTS "korisnici" CASCADE;
DROP TABLE IF EXISTS "isplate" CASCADE;
DROP TABLE IF EXISTS "personal_access_tokens" CASCADE;
DROP TABLE IF EXISTS "sessions" CASCADE;
DROP TABLE IF EXISTS "cache" CASCADE;
DROP TABLE IF EXISTS "cache_locks" CASCADE;
DROP TABLE IF EXISTS "jobs" CASCADE;
DROP TABLE IF EXISTS "job_batches" CASCADE;
DROP TABLE IF EXISTS "failed_jobs" CASCADE;
DROP TABLE IF EXISTS "password_reset_tokens" CASCADE;
DROP TABLE IF EXISTS "users" CASCADE;
DROP TABLE IF EXISTS "migrations" CASCADE;
CREATE TABLE "korisnici" (
    "korisnikid"   SERIAL PRIMARY KEY,
    "ime"          VARCHAR(50) NOT NULL CHECK (ime ~ '^[A-Za-zÀ-žА-яЂ-џЁё ]+$'),
    "prezime"      VARCHAR(50) NOT NULL CHECK (prezime ~ '^[A-Za-zÀ-žА-яЂ-џЁё ]+$'),
    "uloga"        VARCHAR(20) NOT NULL CHECK (uloga IN ('krojač', 'šef')),
    "korisnickoime" VARCHAR(50) NOT NULL UNIQUE,
    "lozinka"      VARCHAR(255) NOT NULL
);
CREATE TABLE "klijenti" (
    "klijentid"  SERIAL PRIMARY KEY,
    "ime"        VARCHAR(50) NOT NULL CHECK (ime ~ '^[A-Za-zÀ-žА-яЂ-џЁё ]+$'),
    "prezime"    VARCHAR(50) NOT NULL CHECK (prezime ~ '^[A-Za-zÀ-žА-яЂ-џЁё ]+$'),
    "telefon"    VARCHAR(20) NOT NULL CHECK (telefon ~ '^[0-9+\-() ]+$'),
    "email"      VARCHAR(100) UNIQUE CHECK (email ~ '^[^@\s]+@[^@\s]+\.[^@\s]+$'),
    "napomene"   VARCHAR(255)
);
CREATE TABLE "mere" (
    "mereid"        SERIAL PRIMARY KEY,
    "klijentid"     INTEGER NOT NULL REFERENCES "klijenti"("klijentid") ON DELETE CASCADE,
    "tipodece"      VARCHAR(30) NOT NULL,
    "obimgrudi"     NUMERIC(5,2) CHECK (obimgrudi > 0),
    "obimstruka"    NUMERIC(5,2) CHECK (obimstruka > 0),
    "obimkukova"    NUMERIC(5,2) CHECK (obimkukova > 0),
    "duzinarukava"  NUMERIC(5,2) CHECK (duzinarukava > 0),
    "datumunosa"    DATE NOT NULL DEFAULT CURRENT_DATE
);
CREATE INDEX idx_mere_klijentid ON mere(klijentid);
CREATE TABLE "narudzbine" (
    "narudzbinaid"  SERIAL PRIMARY KEY,
    "klijentid"     INTEGER NOT NULL REFERENCES "klijenti"("klijentid"),
    "korisnikid"    INTEGER NOT NULL REFERENCES "korisnici"("korisnikid"),
    "tipodece"      VARCHAR(30) NOT NULL,
    "datumkreiranja" DATE NOT NULL DEFAULT CURRENT_DATE,
    "rokprobe"      DATE NOT NULL,
    "rokizrade"     DATE NOT NULL,
    "rokisporuke"   DATE NOT NULL,
    "status"        VARCHAR(20) NOT NULL,
    "napomene"      TEXT,
    "cena"          NUMERIC(10,2) NOT NULL CHECK (cena > 0)
);
CREATE INDEX idx_narudzbine_klijentid ON narudzbine(klijentid);
CREATE INDEX idx_narudzbine_korisnikid ON narudzbine(korisnikid);
CREATE INDEX idx_narudzbine_status ON narudzbine(status);
CREATE TABLE "izmene_narudzbine" (
    "izmenaid"      SERIAL PRIMARY KEY,
    "narudzbinaid"  INTEGER NOT NULL REFERENCES "narudzbine"("narudzbinaid") ON DELETE CASCADE,
    "opisizmene"    TEXT NOT NULL,
    "datumizmene"   DATE NOT NULL DEFAULT CURRENT_DATE
);
CREATE INDEX idx_izmene_narudzbinaid ON izmene_narudzbine(narudzbinaid);
CREATE TABLE "placanja" (
    "placanjeid"    SERIAL PRIMARY KEY,
    "narudzbinaid"  INTEGER NOT NULL REFERENCES "narudzbine"("narudzbinaid") ON DELETE CASCADE,
    "iznos"         NUMERIC(10,2) NOT NULL CHECK (iznos > 0),
    "tipplacanja"   VARCHAR(20) NOT NULL CHECK (tipplacanja IN ('kapara', 'ostatak', 'sve')),
    "datumplacanja" DATE NOT NULL DEFAULT CURRENT_DATE,
    "status"        VARCHAR(20) NOT NULL CHECK (status IN ('plaćeno', 'neplaćeno'))
);
CREATE INDEX idx_placanja_narudzbinaid ON placanja(narudzbinaid);
CREATE INDEX idx_placanja_status ON placanja(status);
CREATE TABLE "rasporedi" (
    "rasporedid"    SERIAL PRIMARY KEY,
    "narudzbinaid"  INTEGER NOT NULL REFERENCES "narudzbine"("narudzbinaid") ON DELETE CASCADE,
    "datumprobe"    DATE NOT NULL,
    "datumizrade"   DATE NOT NULL,
    "datumisporuke" DATE NOT NULL
);
CREATE TABLE "zadaci" (
    "zadatakid"     SERIAL PRIMARY KEY,
    "narudzbinaid"  INTEGER NOT NULL REFERENCES "narudzbine"("narudzbinaid") ON DELETE CASCADE,
    "opiszadatka"   VARCHAR(200) NOT NULL,
    "rok"           DATE NOT NULL,
    "status"        VARCHAR(20) NOT NULL DEFAULT 'aktivan'
);
CREATE INDEX idx_zadaci_status ON zadaci(status);
CREATE TABLE "materijali" (
    "materijalid"       SERIAL PRIMARY KEY,
    "naziv"             VARCHAR(50) NOT NULL,
    "tip"               VARCHAR(30) NOT NULL,
    "jedinicamere"      VARCHAR(10) NOT NULL,
    "cenapojedinici"    NUMERIC(10,2) NOT NULL CHECK (cenapojedinici > 0),
    "trenutnakolicina"  NUMERIC(10,2) NOT NULL CHECK (trenutnakolicina >= 0),
    "minimalnakolicina" NUMERIC(10,2) NOT NULL CHECK (minimalnakolicina >= 0)
);
CREATE TABLE "dobavljaci" (
    "dobavljacid"  SERIAL PRIMARY KEY,
    "naziv"        VARCHAR(50) NOT NULL,
    "telefon"      VARCHAR(20) NOT NULL CHECK (telefon ~ '^[0-9+\-() ]+$'),
    "email"        VARCHAR(100) CHECK (email ~ '^[^@\s]+@[^@\s]+\.[^@\s]+$')
);
CREATE TABLE "nabavke" (
    "nabavkaid"     SERIAL PRIMARY KEY,
    "materijalid"   INTEGER NOT NULL REFERENCES "materijali"("materijalid"),
    "dobavljacid"   INTEGER NOT NULL REFERENCES "dobavljaci"("dobavljacid"),
    "kolicina"      NUMERIC(10,2) NOT NULL CHECK (kolicina > 0),
    "cena"          NUMERIC(10,2) NOT NULL CHECK (cena > 0),
    "datumnabavke"  DATE NOT NULL DEFAULT CURRENT_DATE
);
CREATE INDEX idx_nabavke_materijalid ON nabavke(materijalid);
CREATE INDEX idx_nabavke_dobavljacid ON nabavke(dobavljacid);
CREATE TABLE "potrosnja" (
    "potrosnjaid"   SERIAL PRIMARY KEY,
    "narudzbinaid"  INTEGER NOT NULL REFERENCES "narudzbine"("narudzbinaid") ON DELETE CASCADE,
    "materijalid"   INTEGER NOT NULL REFERENCES "materijali"("materijalid"),
    "kolicina"      NUMERIC(10,2) NOT NULL CHECK (kolicina > 0)
);
CREATE INDEX idx_potrosnja_narudzbinaid ON potrosnja(narudzbinaid);
CREATE INDEX idx_potrosnja_materijalid ON potrosnja(materijalid);
CREATE TABLE "poruke" (
    "porukaid"    SERIAL PRIMARY KEY,
    "klijentid"   INTEGER NOT NULL REFERENCES "klijenti"("klijentid") ON DELETE CASCADE,
    "korisnikid"  INTEGER NOT NULL REFERENCES "korisnici"("korisnikid"),
    "sadrzaj"     TEXT NOT NULL,
    "datumslanja" TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    "tipporuke"   VARCHAR(20) NOT NULL CHECK (tipporuke IN ('obaveštenje', 'informacije')),
    "status"      VARCHAR(20) NOT NULL DEFAULT 'poslano'
);
CREATE TABLE "isplate" (
    "isplata_id"  BIGSERIAL PRIMARY KEY,
    "id_radnika"  BIGINT NOT NULL,
    "ime"         VARCHAR(255) NOT NULL,
    "iznos"       NUMERIC(10,2) NOT NULL,
    "mesec"       VARCHAR(7) NOT NULL,  
    "created_at"  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    "updated_at"  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX idx_isplate_radnika ON isplate(id_radnika);
CREATE INDEX idx_isplate_mesec ON isplate(mesec);
CREATE TABLE "migrations" (
    "id"        SERIAL PRIMARY KEY,
    "migration" VARCHAR(255) NOT NULL,
    "batch"     INTEGER NOT NULL
);
CREATE TABLE "personal_access_tokens" (
    "id"             BIGSERIAL PRIMARY KEY,
    "tokenable_type" VARCHAR(255) NOT NULL,
    "tokenable_id"   BIGINT NOT NULL,
    "name"           TEXT NOT NULL,
    "token"          VARCHAR(64) NOT NULL UNIQUE,
    "abilities"      TEXT,
    "last_used_at"   TIMESTAMP,
    "expires_at"     TIMESTAMP,
    "created_at"     TIMESTAMP,
    "updated_at"     TIMESTAMP
);
CREATE INDEX personal_access_tokens_tokenable ON personal_access_tokens(tokenable_type, tokenable_id);
CREATE TABLE "sessions" (
    "id"            VARCHAR(255) PRIMARY KEY,
    "user_id"       BIGINT,
    "ip_address"    VARCHAR(45),
    "user_agent"    TEXT,
    "payload"       TEXT NOT NULL,
    "last_activity" INTEGER NOT NULL
);
CREATE INDEX sessions_last_activity_index ON sessions(last_activity);
CREATE TABLE "cache" (
    "key"        VARCHAR(255) PRIMARY KEY,
    "value"      TEXT NOT NULL,
    "expiration" INTEGER NOT NULL
);
CREATE TABLE "cache_locks" (
    "key"        VARCHAR(255) PRIMARY KEY,
    "owner"      VARCHAR(255) NOT NULL,
    "expiration" INTEGER NOT NULL
);
