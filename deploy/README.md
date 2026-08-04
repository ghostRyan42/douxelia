# Déploiement

L'application tourne en conteneurs derrière le nginx de l'hôte. Deux images
sont produites depuis un `Dockerfile` unique, à partir des mêmes étapes de
build — elles proviennent donc toujours du même commit, ce qui interdit toute
dérive entre le code PHP et le bundle SSR.

| Service | Image | Rôle |
| --- | --- | --- |
| `app` | `<registry>/app` | FrankenPHP : sert les assets et PHP |
| `ssr` | `<registry>/ssr` | Rendu serveur Inertia, port interne 13714 |
| `worker` | `<registry>/app` | `queue:work` (mails, traitements différés) |
| `db` | `mysql:8.0` | Base de données, volume `db-data` |

Seul `app` publie un port, et uniquement sur `127.0.0.1` : le nginx de l'hôte
est le seul chemin d'accès depuis l'extérieur.

## Première installation sur le serveur

```bash
sudo mkdir -p /srv/douxelia && cd /srv/douxelia

# Fichiers à déposer (depuis le dépôt)
#   compose.yml
#   deploy/deploy.sh          → ./deploy.sh
#   deploy/.env.deploy.example → ./.env.deploy
#   .env.example               → ./.env

cp .env.deploy.example .env.deploy   # registry, port, identifiants MySQL
cp .env.example .env                 # configuration applicative
```

Renseigner `.env` :

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://douxeliaboutique.com

DB_CONNECTION=mysql
DB_HOST=db                 # nom du service compose
DB_DATABASE=douxelia
DB_USERNAME=douxelia
DB_PASSWORD=…              # identique à .env.deploy

SESSION_DRIVER=database
QUEUE_CONNECTION=database

INERTIA_SSR_ENABLED=true
# INERTIA_SSR_URL est fixée par compose.yml
```

Puis :

```bash
docker login registry.gitlab.com
php artisan key:generate --show   # ou copier une clé existante dans APP_KEY
./deploy.sh latest
```

Enfin, le vhost de l'hôte :

```bash
sudo cp nginx-douxelia.conf.example /etc/nginx/sites-available/douxelia
sudo ln -s /etc/nginx/sites-available/douxelia /etc/nginx/sites-enabled/
sudo certbot --nginx -d douxeliaboutique.com -d www.douxeliaboutique.com
sudo nginx -t && sudo systemctl reload nginx
```

## Déploiements suivants

Automatiques : tout commit sur `main` déclenche tests → construction → SSH vers
le serveur → `./deploy.sh <sha>`.

Manuellement, si besoin :

```bash
cd /srv/douxelia && ./deploy.sh <tag>
```

## Retour arrière

Chaque build laisse une image taguée par le SHA court du commit. Revenir en
arrière ne reconstruit rien :

```bash
./deploy.sh <sha-precedent> --skip-migrations
```

Depuis GitLab, le job manuel `rollback:production` fait la même chose ; il faut
lui passer `ROLLBACK_TAG`.

`--skip-migrations` est volontaire : Laravel ne sait pas défaire une migration
de données. Si la version fautive en contenait, il faut décider explicitement
quoi rejouer.

## Variables à définir dans GitLab

`Settings → CI/CD → Variables` :

| Variable | Type | Contenu |
| --- | --- | --- |
| `SSH_PRIVATE_KEY` | File, protégée | Clé privée de l'utilisateur de déploiement |
| `SSH_KNOWN_HOSTS` | File | Sortie de `ssh-keyscan <hôte>` |
| `DEPLOY_HOST` | Variable | IP ou nom du serveur |
| `DEPLOY_USER` | Variable | Utilisateur de déploiement |
| `DEPLOY_PATH` | Variable | `/srv/douxelia` |

L'utilisateur de déploiement doit appartenir au groupe `docker` et n'a besoin
d'aucun accès sudo.

## Stockage du registry

Sur gitlab.com, les images comptent dans le quota de stockage du namespace. À
configurer dès le premier déploiement — `Settings → Packages and registries →
Clean up image tags` :

- conserver les **10** tags les plus récents ;
- garder `latest` (expression `latest`) ;
- supprimer les tags de plus de **30 jours** ;
- exécution **hebdomadaire**.

Sans cette règle, à ~430 Mo par image et un déploiement par jour, le quota
gratuit sature en quelques semaines.

## Coupure lors du déploiement

`docker compose up -d` recrée les conteneurs modifiés : 3 à 5 secondes
d'indisponibilité. Acceptable pour une boutique. Un déploiement sans coupure
demanderait deux instances de `app` et une bascule côté nginx — à envisager si
le trafic le justifie.

## Points de vérification

```bash
docker compose ps                      # tous les services en « healthy »
docker compose logs -f app             # journal applicatif
curl -fsS http://127.0.0.1:8080/up     # sonde de santé Laravel

# Le SSR répond-il ?
docker compose exec app curl -fsS -X POST http://ssr:13714/render \
  -H 'Content-Type: application/json' -d '{"component":"AboutUs","props":{},"url":"/","version":"1"}'
```

Si le SSR tombe, Inertia bascule automatiquement sur un rendu côté client : le
site reste debout, seul le référencement des pages publiques se dégrade.
