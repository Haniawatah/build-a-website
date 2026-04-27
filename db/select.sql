--
--
--
.mode column
.headers on

--show all users
SELECT
    acronym,
    name,
    role,
    avatar,
    signature
FROM user
;

-- show one user
SELECT
    acronym,
    name,
    role,
    avatar,
    signature
FROM user
WHERE
    acronym = 'admin'
;
-- Get the password for a acronym
SELECT
    password
FROM user
WHERE
    acronym = 'doe'
;