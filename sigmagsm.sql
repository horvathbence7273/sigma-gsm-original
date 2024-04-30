create table migrations
(
    id        int unsigned auto_increment
        primary key,
    migration varchar(255) not null,
    batch     int          not null
);

INSERT INTO sigmagsm.migrations (id, migration, batch) VALUES (1, '2014_10_12_000000_create_users_table', 1);
INSERT INTO sigmagsm.migrations (id, migration, batch) VALUES (2, '2014_10_12_100000_create_password_reset_tokens_table', 1);
INSERT INTO sigmagsm.migrations (id, migration, batch) VALUES (3, '2019_08_19_000000_create_failed_jobs_table', 1);
INSERT INTO sigmagsm.migrations (id, migration, batch) VALUES (4, '2019_12_14_000001_create_personal_access_tokens_table', 1);
INSERT INTO sigmagsm.migrations (id, migration, batch) VALUES (5, '2024_04_21_180628_create_manufacturers_table', 1);
INSERT INTO sigmagsm.migrations (id, migration, batch) VALUES (6, '2024_04_23_151310_create_services_table', 1);
INSERT INTO sigmagsm.migrations (id, migration, batch) VALUES (7, '2024_04_23_155535_create_service_user_table', 1);
INSERT INTO sigmagsm.migrations (id, migration, batch) VALUES (8, '2024_04_26_120233_create_phones_table', 1);
INSERT INTO sigmagsm.migrations (id, migration, batch) VALUES (9, '2024_04_28_164802_create_roles_table', 1);
INSERT INTO sigmagsm.migrations (id, migration, batch) VALUES (10, '2024_04_28_165000_create_role_user_table', 1);
INSERT INTO sigmagsm.migrations (id, migration, batch) VALUES (11, '2024_04_28_175322_add_role_to_users_table', 1);
INSERT INTO sigmagsm.migrations (id, migration, batch) VALUES (12, '2024_04_30_121804_create_phone_user_table', 1);


create table users
(
    id                bigint unsigned auto_increment
        primary key,
    name              varchar(255)               not null,
    email             varchar(255)               not null,
    email_verified_at timestamp                  null,
    password          varchar(255)               not null,
    remember_token    varchar(100)               null,
    created_at        timestamp                  null,
    updated_at        timestamp                  null,
    role              varchar(10) default 'user' not null,
    constraint users_email_unique
        unique (email)
);

INSERT INTO sigmagsm.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role) VALUES (1, 'admin', 'admin@sigmagsm.com', null, '$2y$12$VpkQN//T3PBvezi0Pze1lelFZdDi16t5ogmyWrhXxmWo2GLHEb0OC', null, null, null, 'admin');
INSERT INTO sigmagsm.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role) VALUES (2, 'Devan Haley Sr.', 'haven70@example.com', '2024-04-30 20:37:02', '$2y$12$xShzFH6c/2cPf1kL74oTROpkQhb0vd96mwnuWPjKz9sKht.yl9t1W', 'x08iKNrDEo', '2024-04-30 20:37:02', '2024-04-30 20:37:02', 'user');
INSERT INTO sigmagsm.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role) VALUES (3, 'Delaney McLaughlin', 'bauch.cristal@example.com', '2024-04-30 20:37:02', '$2y$12$xShzFH6c/2cPf1kL74oTROpkQhb0vd96mwnuWPjKz9sKht.yl9t1W', 'hBax2XtFXh', '2024-04-30 20:37:02', '2024-04-30 20:37:02', 'user');
INSERT INTO sigmagsm.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role) VALUES (4, 'Luella Towne', 'fritsch.joannie@example.com', '2024-04-30 20:37:02', '$2y$12$xShzFH6c/2cPf1kL74oTROpkQhb0vd96mwnuWPjKz9sKht.yl9t1W', '3NhwOBSePX', '2024-04-30 20:37:02', '2024-04-30 20:37:02', 'user');
INSERT INTO sigmagsm.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role) VALUES (5, 'Dr. Dominique Ruecker PhD', 'derdman@example.net', '2024-04-30 20:37:02', '$2y$12$xShzFH6c/2cPf1kL74oTROpkQhb0vd96mwnuWPjKz9sKht.yl9t1W', 'aFDSV5XPet', '2024-04-30 20:37:02', '2024-04-30 20:37:02', 'user');
INSERT INTO sigmagsm.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role) VALUES (6, 'Lavern Koss', 'princess.keeling@example.org', '2024-04-30 20:37:02', '$2y$12$xShzFH6c/2cPf1kL74oTROpkQhb0vd96mwnuWPjKz9sKht.yl9t1W', 'uoj6j8ZKW5', '2024-04-30 20:37:02', '2024-04-30 20:37:02', 'user');
INSERT INTO sigmagsm.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role) VALUES (7, 'Broderick Gusikowski IV', 'lou49@example.org', '2024-04-30 20:37:02', '$2y$12$xShzFH6c/2cPf1kL74oTROpkQhb0vd96mwnuWPjKz9sKht.yl9t1W', '6AsPdw6Ex5', '2024-04-30 20:37:02', '2024-04-30 20:37:02', 'user');
INSERT INTO sigmagsm.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role) VALUES (8, 'Kavon Schulist', 'kayley58@example.net', '2024-04-30 20:37:02', '$2y$12$xShzFH6c/2cPf1kL74oTROpkQhb0vd96mwnuWPjKz9sKht.yl9t1W', 'DcaQ3H3Qkg', '2024-04-30 20:37:02', '2024-04-30 20:37:02', 'user');
INSERT INTO sigmagsm.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role) VALUES (9, 'Sheila Stark', 'schmeler.beaulah@example.net', '2024-04-30 20:37:02', '$2y$12$xShzFH6c/2cPf1kL74oTROpkQhb0vd96mwnuWPjKz9sKht.yl9t1W', '2j5bakeQef', '2024-04-30 20:37:02', '2024-04-30 20:37:02', 'user');
INSERT INTO sigmagsm.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role) VALUES (10, 'Cathy Wilderman', 'elizabeth.stark@example.com', '2024-04-30 20:37:02', '$2y$12$xShzFH6c/2cPf1kL74oTROpkQhb0vd96mwnuWPjKz9sKht.yl9t1W', 'U2GrAnwrsm', '2024-04-30 20:37:02', '2024-04-30 20:37:02', 'user');
INSERT INTO sigmagsm.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role) VALUES (11, 'Dr. Alvah Koepp', 'franecki.lou@example.org', '2024-04-30 20:37:02', '$2y$12$xShzFH6c/2cPf1kL74oTROpkQhb0vd96mwnuWPjKz9sKht.yl9t1W', 'VvWfg6zdin', '2024-04-30 20:37:02', '2024-04-30 20:37:02', 'user');

create table password_reset_tokens
(
    email      varchar(255) not null
        primary key,
    token      varchar(255) not null,
    created_at timestamp    null
);

create table failed_jobs
(
    id         bigint unsigned auto_increment
        primary key,
    uuid       varchar(255)                        not null,
    connection text                                not null,
    queue      text                                not null,
    payload    longtext                            not null,
    exception  longtext                            not null,
    failed_at  timestamp default CURRENT_TIMESTAMP not null,
    constraint failed_jobs_uuid_unique
        unique (uuid)
);

create table personal_access_tokens
(
    id             bigint unsigned auto_increment
        primary key,
    tokenable_type varchar(255)    not null,
    tokenable_id   bigint unsigned not null,
    name           varchar(255)    not null,
    token          varchar(64)     not null,
    abilities      text            null,
    last_used_at   timestamp       null,
    expires_at     timestamp       null,
    created_at     timestamp       null,
    updated_at     timestamp       null,
    constraint personal_access_tokens_token_unique
        unique (token)
);

create index personal_access_tokens_tokenable_type_tokenable_id_index
    on personal_access_tokens (tokenable_type, tokenable_id);

create table manufacturers
(
    id         bigint unsigned auto_increment
        primary key,
    name       varchar(50) not null,
    created_at timestamp   null,
    updated_at timestamp   null,
    deleted_at timestamp   null
);

INSERT INTO sigmagsm.manufacturers (id, name, created_at, updated_at, deleted_at) VALUES (1, 'Apfel', null, null, null);
INSERT INTO sigmagsm.manufacturers (id, name, created_at, updated_at, deleted_at) VALUES (2, 'Singsung', null, null, null);
INSERT INTO sigmagsm.manufacturers (id, name, created_at, updated_at, deleted_at) VALUES (3, 'Xayomi', null, null, null);
INSERT INTO sigmagsm.manufacturers (id, name, created_at, updated_at, deleted_at) VALUES (4, 'Hwei', null, null, null);
INSERT INTO sigmagsm.manufacturers (id, name, created_at, updated_at, deleted_at) VALUES (5, 'GL', null, null, null);

create table services
(
    id             bigint unsigned auto_increment
        primary key,
    name           varchar(255)  not null,
    description    text          not null,
    price          decimal(8, 2) not null,
    estimated_time int           not null,
    created_at     timestamp     null,
    updated_at     timestamp     null
);

INSERT INTO sigmagsm.services (id, name, description, price, estimated_time, created_at, updated_at) VALUES (1, 'Screen Replacement', 'Replacing cracked or unresponsive screens.', 149.99, 120, null, null);
INSERT INTO sigmagsm.services (id, name, description, price, estimated_time, created_at, updated_at) VALUES (2, 'Battery Replacement', 'Replacing old or faulty batteries.', 79.99, 60, null, null);
INSERT INTO sigmagsm.services (id, name, description, price, estimated_time, created_at, updated_at) VALUES (3, 'Charging Port Repair', 'Fixing issues related to charging the device.', 69.99, 90, null, null);
INSERT INTO sigmagsm.services (id, name, description, price, estimated_time, created_at, updated_at) VALUES (4, 'Water Damage Repair', 'Repairing damage caused by liquid exposure.', 99.99, 180, null, null);
INSERT INTO sigmagsm.services (id, name, description, price, estimated_time, created_at, updated_at) VALUES (5, 'Software Update Installation', 'Updating to the latest operating system version.', 49.99, 30, null, null);
INSERT INTO sigmagsm.services (id, name, description, price, estimated_time, created_at, updated_at) VALUES (6, 'Data Recovery', 'Retrieving lost or inaccessible data.', 129.99, 120, null, null);
INSERT INTO sigmagsm.services (id, name, description, price, estimated_time, created_at, updated_at) VALUES (7, 'Camera Repair', 'Fixing the front or back camera issues.', 89.99, 90, null, null);
INSERT INTO sigmagsm.services (id, name, description, price, estimated_time, created_at, updated_at) VALUES (8, 'Speaker/Microphone Repair', 'Repairing or replacing audio components.', 59.99, 60, null, null);
INSERT INTO sigmagsm.services (id, name, description, price, estimated_time, created_at, updated_at) VALUES (9, 'Button Replacement', 'Replacing non-functional buttons.', 49.99, 45, null, null);
INSERT INTO sigmagsm.services (id, name, description, price, estimated_time, created_at, updated_at) VALUES (10, 'Signal Repair', 'Addressing cellular or Wi-Fi connectivity issues.', 79.99, 90, null, null);
INSERT INTO sigmagsm.services (id, name, description, price, estimated_time, created_at, updated_at) VALUES (11, 'Diagnostic Service', 'General diagnostic to identify issues.', 29.99, 30, null, null);
INSERT INTO sigmagsm.services (id, name, description, price, estimated_time, created_at, updated_at) VALUES (12, 'Accessory Installation', 'Installing screen protectors or cases.', 19.99, 15, null, null);

create table service_users
(
    id         bigint unsigned auto_increment
        primary key,
    user_id    bigint unsigned not null,
    service_id bigint unsigned not null,
    phone_name varchar(60)     not null,
    created_at timestamp       null,
    updated_at timestamp       null,
    constraint service_users_service_id_foreign
        foreign key (service_id) references services (id),
    constraint service_users_user_id_foreign
        foreign key (user_id) references users (id)
);

create table phones
(
    id              bigint unsigned auto_increment
        primary key,
    name            varchar(255)    not null,
    manufacturer_id bigint unsigned not null,
    operatingSystem varchar(20)     not null,
    batteryCapacity int             not null,
    RAM             int             not null,
    colorOptions    varchar(255)    not null,
    price           int             not null,
    created_at      timestamp       null,
    updated_at      timestamp       null,
    constraint phones_manufacturer_id_foreign
        foreign key (manufacturer_id) references manufacturers (id)
);

INSERT INTO sigmagsm.phones (id, name, manufacturer_id, operatingSystem, batteryCapacity, RAM, colorOptions, price, created_at, updated_at) VALUES (1, 'uPhone 14 Pro Max', 1, 'iOS', 4323, 6, 'Deep Purple, Silver, Gold, Space Black', 1099, null, null);
INSERT INTO sigmagsm.phones (id, name, manufacturer_id, operatingSystem, batteryCapacity, RAM, colorOptions, price, created_at, updated_at) VALUES (2, 'Singsung Universe S22', 2, 'Android', 3700, 8, 'Phantom Black, White, Pink Gold, Green', 799, null, null);
INSERT INTO sigmagsm.phones (id, name, manufacturer_id, operatingSystem, batteryCapacity, RAM, colorOptions, price, created_at, updated_at) VALUES (3, 'Xayomi Mi 11', 3, 'Android', 4600, 8, 'Horizon Blue, Cloud White, Midnight Gray', 749, null, null);
INSERT INTO sigmagsm.phones (id, name, manufacturer_id, operatingSystem, batteryCapacity, RAM, colorOptions, price, created_at, updated_at) VALUES (4, 'uPhone 13', 1, 'iOS', 3240, 4, 'Pink, Blue, Midnight, Starlight, Red', 699, null, null);
INSERT INTO sigmagsm.phones (id, name, manufacturer_id, operatingSystem, batteryCapacity, RAM, colorOptions, price, created_at, updated_at) VALUES (5, 'Singsung Universe Book 20', 2, 'Android', 4300, 8, 'Mystic Bronze, Mystic Green, Mystic Gray', 949, null, null);
INSERT INTO sigmagsm.phones (id, name, manufacturer_id, operatingSystem, batteryCapacity, RAM, colorOptions, price, created_at, updated_at) VALUES (6, 'Xayomi Blueyu Book 11', 3, 'Android', 5000, 4, 'Graphite Gray, Pearl White, Star Blue', 189, null, null);
INSERT INTO sigmagsm.phones (id, name, manufacturer_id, operatingSystem, batteryCapacity, RAM, colorOptions, price, created_at, updated_at) VALUES (7, 'uPhone SE (2022)', 1, 'iOS', 2018, 4, 'Midnight, Starlight, (PRODUCT)RED', 429, null, null);
INSERT INTO sigmagsm.phones (id, name, manufacturer_id, operatingSystem, batteryCapacity, RAM, colorOptions, price, created_at, updated_at) VALUES (8, 'Singsung Universe Z Flip3', 2, 'Android', 3300, 8, 'Cream, Green, Lavender, Phantom Black', 999, null, null);
INSERT INTO sigmagsm.phones (id, name, manufacturer_id, operatingSystem, batteryCapacity, RAM, colorOptions, price, created_at, updated_at) VALUES (9, 'Xayomi Yu 10', 3, 'Android', 4780, 8, 'Twilight Grey, Coral Green', 699, null, null);
INSERT INTO sigmagsm.phones (id, name, manufacturer_id, operatingSystem, batteryCapacity, RAM, colorOptions, price, created_at, updated_at) VALUES (10, 'uPhone 12', 1, 'iOS', 2815, 4, 'Black, White, Red, Green, Blue, Purple', 799, null, null);
INSERT INTO sigmagsm.phones (id, name, manufacturer_id, operatingSystem, batteryCapacity, RAM, colorOptions, price, created_at, updated_at) VALUES (11, 'Singsung Universe S21', 2, 'Android', 4000, 8, 'Phantom Gray, Phantom White, Phantom Violet, Phantom Pink', 799, null, null);
INSERT INTO sigmagsm.phones (id, name, manufacturer_id, operatingSystem, batteryCapacity, RAM, colorOptions, price, created_at, updated_at) VALUES (12, 'Xayomi Blueyu Book 10', 3, 'Android', 5000, 4, 'Onyx Gray, Pebble White, Lake Green', 199, null, null);
INSERT INTO sigmagsm.phones (id, name, manufacturer_id, operatingSystem, batteryCapacity, RAM, colorOptions, price, created_at, updated_at) VALUES (13, 'uPhone 11', 1, 'iOS', 3110, 4, 'Purple, Yellow, Green, Black, White, Red', 499, null, null);
INSERT INTO sigmagsm.phones (id, name, manufacturer_id, operatingSystem, batteryCapacity, RAM, colorOptions, price, created_at, updated_at) VALUES (14, 'Singsung Universe A52', 2, 'Android', 4500, 6, 'Awesome Black, Awesome White, Awesome Violet, Awesome Blue', 349, null, null);
INSERT INTO sigmagsm.phones (id, name, manufacturer_id, operatingSystem, batteryCapacity, RAM, colorOptions, price, created_at, updated_at) VALUES (15, 'Xayomi Loco X3 NFC', 3, 'Android', 5160, 6, 'Cobalt Blue, Shadow Gray', 229, null, null);

create table roles
(
    id         bigint unsigned auto_increment
        primary key,
    name       varchar(10) not null,
    created_at timestamp   null,
    updated_at timestamp   null
);

INSERT INTO sigmagsm.roles (id, name, created_at, updated_at) VALUES (1, 'admin', null, null);

create table role_user
(
    user_id bigint unsigned not null,
    role_id bigint unsigned not null,
    primary key (user_id, role_id)
);

INSERT INTO sigmagsm.role_user (user_id, role_id) VALUES (1, 1);

create table users
(
    id                bigint unsigned auto_increment
        primary key,
    name              varchar(255)               not null,
    email             varchar(255)               not null,
    email_verified_at timestamp                  null,
    password          varchar(255)               not null,
    remember_token    varchar(100)               null,
    created_at        timestamp                  null,
    updated_at        timestamp                  null,
    role              varchar(10) default 'user' not null,
    constraint users_email_unique
        unique (email)
);

INSERT INTO sigmagsm.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role) VALUES (1, 'admin', 'admin@sigmagsm.com', null, '$2y$12$VpkQN//T3PBvezi0Pze1lelFZdDi16t5ogmyWrhXxmWo2GLHEb0OC', null, null, null, 'admin');
INSERT INTO sigmagsm.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role) VALUES (2, 'Devan Haley Sr.', 'haven70@example.com', '2024-04-30 20:37:02', '$2y$12$xShzFH6c/2cPf1kL74oTROpkQhb0vd96mwnuWPjKz9sKht.yl9t1W', 'x08iKNrDEo', '2024-04-30 20:37:02', '2024-04-30 20:37:02', 'user');
INSERT INTO sigmagsm.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role) VALUES (3, 'Delaney McLaughlin', 'bauch.cristal@example.com', '2024-04-30 20:37:02', '$2y$12$xShzFH6c/2cPf1kL74oTROpkQhb0vd96mwnuWPjKz9sKht.yl9t1W', 'hBax2XtFXh', '2024-04-30 20:37:02', '2024-04-30 20:37:02', 'user');
INSERT INTO sigmagsm.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role) VALUES (4, 'Luella Towne', 'fritsch.joannie@example.com', '2024-04-30 20:37:02', '$2y$12$xShzFH6c/2cPf1kL74oTROpkQhb0vd96mwnuWPjKz9sKht.yl9t1W', '3NhwOBSePX', '2024-04-30 20:37:02', '2024-04-30 20:37:02', 'user');
INSERT INTO sigmagsm.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role) VALUES (5, 'Dr. Dominique Ruecker PhD', 'derdman@example.net', '2024-04-30 20:37:02', '$2y$12$xShzFH6c/2cPf1kL74oTROpkQhb0vd96mwnuWPjKz9sKht.yl9t1W', 'aFDSV5XPet', '2024-04-30 20:37:02', '2024-04-30 20:37:02', 'user');
INSERT INTO sigmagsm.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role) VALUES (6, 'Lavern Koss', 'princess.keeling@example.org', '2024-04-30 20:37:02', '$2y$12$xShzFH6c/2cPf1kL74oTROpkQhb0vd96mwnuWPjKz9sKht.yl9t1W', 'uoj6j8ZKW5', '2024-04-30 20:37:02', '2024-04-30 20:37:02', 'user');
INSERT INTO sigmagsm.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role) VALUES (7, 'Broderick Gusikowski IV', 'lou49@example.org', '2024-04-30 20:37:02', '$2y$12$xShzFH6c/2cPf1kL74oTROpkQhb0vd96mwnuWPjKz9sKht.yl9t1W', '6AsPdw6Ex5', '2024-04-30 20:37:02', '2024-04-30 20:37:02', 'user');
INSERT INTO sigmagsm.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role) VALUES (8, 'Kavon Schulist', 'kayley58@example.net', '2024-04-30 20:37:02', '$2y$12$xShzFH6c/2cPf1kL74oTROpkQhb0vd96mwnuWPjKz9sKht.yl9t1W', 'DcaQ3H3Qkg', '2024-04-30 20:37:02', '2024-04-30 20:37:02', 'user');
INSERT INTO sigmagsm.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role) VALUES (9, 'Sheila Stark', 'schmeler.beaulah@example.net', '2024-04-30 20:37:02', '$2y$12$xShzFH6c/2cPf1kL74oTROpkQhb0vd96mwnuWPjKz9sKht.yl9t1W', '2j5bakeQef', '2024-04-30 20:37:02', '2024-04-30 20:37:02', 'user');
INSERT INTO sigmagsm.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role) VALUES (10, 'Cathy Wilderman', 'elizabeth.stark@example.com', '2024-04-30 20:37:02', '$2y$12$xShzFH6c/2cPf1kL74oTROpkQhb0vd96mwnuWPjKz9sKht.yl9t1W', 'U2GrAnwrsm', '2024-04-30 20:37:02', '2024-04-30 20:37:02', 'user');
INSERT INTO sigmagsm.users (id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role) VALUES (11, 'Dr. Alvah Koepp', 'franecki.lou@example.org', '2024-04-30 20:37:02', '$2y$12$xShzFH6c/2cPf1kL74oTROpkQhb0vd96mwnuWPjKz9sKht.yl9t1W', 'VvWfg6zdin', '2024-04-30 20:37:02', '2024-04-30 20:37:02', 'user');

create table phone_users
(
    id         bigint unsigned auto_increment
        primary key,
    user_id    bigint unsigned not null,
    phone_id   bigint unsigned not null,
    created_at timestamp       null,
    updated_at timestamp       null,
    constraint phone_users_phone_id_foreign
        foreign key (phone_id) references phones (id),
    constraint phone_users_user_id_foreign
        foreign key (user_id) references users (id)
);

