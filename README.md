# How to Run

1. install docker
2. install docker compose
3. ```docker-compose up --build```

How to seed:
1. run the docker first
2. ```docker exec nimonspedia-php php /var/www/html/src/scripts/seeder.php```

# Architecture

Here, we use MVC architecture, simply put

**Model**: Interaction to DB is done here.

**View**: HTML templates are here.

**Controller**: Logic is here. Routes are also directed here, that means the controller decides which HTML template to load. 

The flow on browser request is like this:
Browser -> HTTP request to public/index.php (router) → Controller (authentication/validate/load models) → Choose between render View (HTML) or redirect or return JSON → Browser.

(butuh feedback buat architecture-nya)
