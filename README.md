# How to Run

## Running the docker
1. Install docker
2. Install docker-compose
3. ```docker-compose up --build```

## Running the seeder manually
1. Run the docker first
2. ```docker exec nimonspedia-php php /var/www/html/src/scripts/seeder.php```

## Loading the database dump
To load the database dump, follow these steps:

1.  Ensure your Docker containers are running (`docker-compose up -d`).
2.  Copy the `database_dump.sql` file into the `nimonspedia-db` container:
    ```bash
    docker cp sql/database_dump.sql nimonspedia-db:/tmp/database_dump.sql
    ```
3.  Clear the database first:
    ```
    docker exec nimonspedia-db psql -U nimons_user -d nimonspedia_db -c "DROP SCHEMA public CASCADE; CREATE SCHEMA public;"
    ```
4.  Execute the `psql` command inside the database container to restore the dump:
    ```bash
    docker exec nimonspedia-db psql -U nimons_user -d nimonspedia_db -f /tmp/database_dump.sql
    ```
    You will be prompted for the password, which is `nimons_password`.

# Architecture

Here, we use MVC architecture, simply put

**Model**: Interaction to DB is done here.

**View**: HTML templates are here.

**Controller**: Logic is here. Routes are also directed here, that means the controller decides which HTML template to load. 

The flow on browser request is like this:
Browser -> HTTP request to public/index.php (router) → Controller (authentication/validate/load models) → Choose between render View (HTML) or redirect or return JSON → Browser.