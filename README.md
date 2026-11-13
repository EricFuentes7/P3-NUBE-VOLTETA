# VOLTETA 🚲 🌱

**Projecte P201 — 2n de DAW**  
**Equip:** Emma Padern, Raúl Osuna i José Hernández.

## 1. Què és Volteta?

Volteta és el nostre projecte de lloguer de bicicletes. 

La idea era fer una web on una persona pogués mirar les bicicletes, consultar els preus i reservar-ne una sense haver d'anar presencialment a cap lloc. 

També volíem que el projecte tingués relació amb la mobilitat sostenible, ja que fer servir la bicicleta és una alternativa al cotxe per a molts desplaçaments.

Hem intentat que la web sigui fàcil d'utilitzar i que tant els usuaris com els administradors tinguin les opcions que necessiten.

## 2. Objectius i funcionalitats

Els objectius principals han estat muntar una aplicació PHP connectada a una base de dades, poder gestionar reserves reals de bicicletes i practicar el treball en equip amb Git i GitHub.

**Sense iniciar sessió**, un visitant pot entrar a la pàgina principal, consultar el catàleg de bicicletes, els preus i tarifes, la galeria, la informació del projecte i la petjada de carboni.

**Amb un compte d'usuari**, es pot registrar, iniciar sessió, consultar el perfil (amb opció de fer-se una foto amb la webcam), escollir una bicicleta, seleccionar la data i la tarifa, fer una reserva, veure l'historial, demanar una cancel·lació i reportar incidències. També hi ha una pàgina per valorar una reserva.

**L'administrador** disposa d'apartats separats per gestionar bicicletes, revisar reserves i cancel·lacions, gestionar usuaris, moderar comentaris i gestionar les incidències reportades.

Hem implementat la descàrrega de les reserves en format PDF, l'opció d'afegir-les al calendari (ICS), la pàgina per consultar la petjada de carboni, una **API REST** per a la gestió d'estoc i reparacions, i un mapa interactiu amb **Leaflet** per als punts d'interès.

## 3. Qui som i com ens hem organitzat

Som **Emma Padern, Raúl Osuna i José Hernández**. Hem treballat amb un repositori compartit i diferents branques per no estar modificant tots la mateixa part alhora.

**Repartiment de tasques:**

- **Emma:** 
    - Docker
    - Bicycle
    - Rental History
    - Gallery 
    - Sign in 
    - Reservation 
    - Index
    - Admin reservation
    - WebCam
    - Figma
    - Admin users

- **Raúl:** 
    - Docker
    - Rates
    - About us 
    - Admin bicicletes
    - Footer
    - Save Reservation
    - WebCam
    - Figma
    - Admin Navigation

- **Jose:** 
    - Docker
    - Header
    - Logout
    - Cancellation
    - Profile
    - Rating
    - Sign up 
    - Admin comments
    - DataTable
    - Admin incidences
    - Figma

- **En comú:** revisió del funcionament, proves, resolució de conflictes i integració dels canvis.

## 4. Tecnologies i eines

- **PHP:** lògica de l'aplicació, controladors i gestió de formularis.
- **MySQL:** base de dades d'usuaris, bicicletes, tarifes, reserves i valoracions.
- **PDO:** connexió a MySQL i consultes preparades.
- **HTML, CSS i JavaScript:** estructura, disseny, formularis i interacció de la web.
- **Bootstrap:** utilitzat en algunes pantalles per ajudar amb els estils.
- **Emeset:** estructura de peticions i respostes que fem servir al projecte.
- **Docker i Docker Compose:** posar en marxa la web i la base de dades amb contenidors.
- **Git i GitHub:** compartir els canvis del grup i gestionar les branques.
- **Leaflet:** llibreria de mapes interactius per mostrar els punts d'interès.
- **DataTables:** llibreria per millorar la visualització de les taules a l'administració.
- **Webcam API:** per capturar imatges des del navegador.
- **AWS (EC2):** servidor al núvol on s'ha desplegat l'aplicació final.

## 5. Com està organitzat el projecte

Hem seguit una estructura semblant al patró **MVC**, per separar les consultes a la base de dades de la lògica PHP i de les pàgines que veu l'usuari.

```text
P2-Padern-Osuna-Hernandez/
├── deploy/docker/
│   - .env
│   - .env.example
│   - compose.yaml
├── public/
│   - index.php
│   ├── css/
│   │   - about.css
│   │   - admin.css
│   │   - adminIncidences.css
│   │   - bicycle.css
│   │   - cancellation.css
│   │   - carbonFootprint.css
│   │   - footer.css
│   │   - gallery.css
│   │   - header.css
│   │   - index.css
│   │   - legal.css
│   │   - policy.css
│   │   - profile.css
│   │   - rates.css
│   │   - rating.css
│   │   - rentalHistory.css
│   │   - reportIncident.css
│   │   - reservation.css
│   │   - saveReservation.css
│   │   - signIn.css
│   │   - signUp.css
│   │   - web.css
│   ├── Images/
│   │   - bicicleta.png
│   │   (i carpetes: about, ambient, bd, bicycle, frontPage, icon, logo, profiles)
│   └── js/
│       - adminIncidences.js
│       - gallery.js
│       - header.js
│       - index.js
│       - rating.js
│       - reservation.js
│       - saveReservation.js
│       - webcam.js
├── src/
│   - config.php
│   - Container.php
│   ├── controllers/
│   │   - ctrlAbout.php
│   │   - ctrlAdminBicycles.php
│   │   - ctrlAdminBicyclesAction.php
│   │   - ctrlAdminComments.php
│   │   - ctrlAdminCommentsAction.php
│   │   - ctrlAdminIncidences.php
│   │   - ctrlAdminReservations.php
│   │   - ctrlAdminReservationsAction.php
│   │   - ctrlAdminUsers.php
│   │   - ctrlAdminUsersAction.php
│   │   - ctrlApiBroken.php
│   │   - ctrlApiRepair.php
│   │   - ctrlApiStock.php
│   │   - ctrlBicycle.php
│   │   - ctrlCancellation.php
│   │   - ctrlCarbonFootprint.php
│   │   - ctrlGallery.php
│   │   - ctrlIndex.php
│   │   - ctrlJson.php
│   │   - ctrlLegal.php
│   │   - ctrlLogout.php
│   │   - ctrlPolicy.php
│   │   - ctrlProfile.php
│   │   - ctrlRates.php
│   │   - ctrlRating.php
│   │   - ctrlRentalHistory.php
│   │   - ctrlReportIncidence.php
│   │   - ctrlReservation.php
│   │   - ctrlSaveReservation.php
│   │   - ctrlSignIn.php
│   │   - ctrlSignUp.php
│   ├── Emeset/
│   │   - Container.php
│   │   - Request.php
│   │   - Response.php
│   ├── middleware/
│   │   - admin.php
│   │   - auth.php
│   │   - example.php
│   ├── Models/
│   │   - Bicycles.php
│   │   - Cancellation.php
│   │   - Db.php
│   │   - Incidence.php
│   │   - PointsOfInterest.php
│   │   - Profile.php
│   │   - Rates.php
│   │   - Rating.php
│   │   - RentalHistory.php
│   │   - Reservations.php
│   │   - SignIn.php
│   │   - SignUp.php
│   │   - Users.php
│   ├── sql/
│   │   - dataBase.sql
│   └── views/
│       ├── components/
│       │   - adminNav.php
│       │   - footer.php
│       │   - header.php
│       - about.php
│       - adminBicycles.php
│       - adminComments.php
│       - adminIncidences.php
│       - adminReservations.php
│       - adminUsers.php
│       - bicycle.php
│       - cancellation.php
│       - carbonFootprint.php
│       - gallery.php
│       - index.php
│       - legal.php
│       - policy.php
│       - profile.php
│       - rates.php
│       - rating.php
│       - rentalHistory.php
│       - reportIncident.php
│       - reservation.php
│       - saveReservation.php
│       - signIn.php
│       - signUp.php
├── Dockerfile
├── LICENSE
└── README.md
```

### 5.1. Pàgines i rutes
Les rutes es gestionen des del fitxer `public/index.php` utilitzant el paràmetre `r` (ex: `http://localhost:8080/public/?r=bicycle`). A continuació es detallen les principals rutes i la seva funcionalitat:

| Pàgina o acció | Ruta | Descripció |
|---|---|---|
| Inici | `/?r=` | Portada del projecte amb el slider i informació inicial. |
| Catàleg | `/?r=bicycle` | Llistat de bicicletes disponibles amb filtres. |
| Detall de bicicleta i reserva | `/?r=reservation&id=X` | Fitxa de la bicicleta i formulari per reservar-la (requereix login). |
| Desar reserva | `/?r=saveReservation` (POST) | Validació i creació de la reserva a la base de dades. |
| Galeria | `/?r=gallery` | Fotografies de l'entorn i les bicicletes. |
| Sobre nosaltres | `/?r=about` | Informació del projecte, valors i punts d'interès (Leaflet). |
| Tarifes | `/?r=rates` | Llistat de preus i condicions. |
| Petjada de carboni | `/?r=carbonFootprint` | Informació sobre sostenibilitat i medi ambient. |
| Inici de sessió | `/?r=signIn` | Formulari d'accés per a usuaris registrats. |
| Registre | `/?r=signUp` | Formulari de creació de compte. |
| Tancar sessió | `/?r=logout` | Finalització de la sessió de l'usuari. |
| Perfil | `/?r=profile` | Dades del compte personal, canvi d'avatar i webcam (requereix login). |
| Historial de lloguers | `/?r=rentalHistory` | Llistat de les reserves fetes per l'usuari (requereix login). |
| Sol·licitar cancel·lació | `/?r=cancellation&id=X` | Petició per cancel·lar una reserva (requereix login). |
| Valorar servei | `/?r=rating&id=X` | Formulari per enviar una valoració (requereix login). |
| Reportar incidència | `/?r=reportIncidence&id=X` | Formulari per informar d'una avaria en una bici (requereix login). |
| API REST - Estoc | `/?r=api-stock` | Retorna JSON amb les bicicletes disponibles. |
| API REST - Espatllades | `/?r=api-broken` | Retorna JSON amb les bicicletes avariades. |
| API REST - Reparar | `/?r=api-repair` (POST) | Actualitza l'estat d'una bici avariada a disponible. |
| Gestió de bicicletes (Admin) | `/?r=adminBicycles` | Panell per crear, editar i esborrar bicicletes. |
| Gestió de reserves (Admin) | `/?r=adminReservations` | Panell per revisar i aprovar cancel·lacions. |
| Gestió de comentaris (Admin) | `/?r=adminComments` | Panell per validar o rebutjar valoracions. |
| Gestió d'usuaris (Admin) | `/?r=adminUsers` | Panell per gestionar els rols dels usuaris. |
| Gestió d'incidències (Admin) | `/?r=adminIncidences` | Panell per veure i gestionar les incidències reportades. |

Per exemple, quan algú entra al catàleg, `public/index.php` identifica la ruta `r=bicycle` i crida `ctrlBicycle.php`. El controlador obté les bicicletes des del model i passa les dades a la vista `bicycle.php`. Ho hem fet separat perquè, si hem de canviar una consulta o un detall visual, no cal tocar tot el projecte.

## 6. Base de dades

Per al desenvolupament de Volteta, vam planificar i dissenyar una base de dades relacional (MySQL). L'objectiu era crear una estructura que ens permetés gestionar de forma eficient i segura les dades dels usuaris, les bicicletes, les reserves, les valoracions, les incidències i els punts d'interès.

Vam dissenyar l'esquema tenint en compte les relacions entre entitats (per exemple, un usuari pot tenir moltes reserves, i una reserva està vinculada a una sola bicicleta) i assegurant la integritat referencial mitjançant claus foranes (Foreign Keys). 

El disseny final de les taules i les seves relacions és el següent:

![Estructura de la Base de Dades](/public/Images/bd/esquema.png)

## 7. Què necessites per executar-lo

La manera que hem preparat és amb **Docker** i **Docker Compose**. També es pot treballar en local amb PHP i MySQL, però cal configurar la connexió correctament.

Per començar, situa't a la carpeta principal del repositori i crea el fitxer d'entorn a partir de l'exemple:

```bash
cp deploy/docker/.env.example deploy/docker/.env
```

Obre `deploy/docker/.env`, posa contrasenyes pròpies a `MYSQL_PASSWORD` i `MYSQL_ROOT_PASSWORD` i revisa `APP_IMAGE`. Si vols utilitzar la imatge construïda amb el codi que tens al repositori, pots fer:

```bash
docker build -t volteta:1.0 .
```

En aquest cas, deixa `APP_IMAGE=volteta:1.0` al `.env`. Si utilitzes una imatge publicada, comprova que la versió contingui els últims canvis.

Arrenca els contenidors:

```bash
docker compose --env-file deploy/docker/.env -f deploy/docker/compose.yaml up -d
```

La web publica el port **8080** del teu ordinador. Amb la configuració del `Dockerfile`, l'entrada és a **http://localhost:8080/public/**.

Per veure si els contenidors s'han iniciat:

```bash
docker compose --env-file deploy/docker/.env -f deploy/docker/compose.yaml ps
```

### Base de dades a Docker

La configuració de Docker crea la base de dades **`volteta`** i executa `src/sql/dataBase.sql` automàticament **la primera vegada que es crea el volum buit de MySQL**. Aquest fitxer defineix les taules principals i incorpora dades de prova.

Si el volum ja existia, els canvis posteriors al SQL **no s'apliquen automàticament**. S'haurà d'importar el SQL manualment o preparar una actualització de la base de dades. No eliminis el volum per provar-ho sense fer còpia de les dades, perquè es perdrien.

### Si volem afegir una funcionalitat

Normalment seguim aquests passos: crear o modificar el mètode del model si cal consultar MySQL, preparar el controlador, afegir la ruta a `public/index.php`, fer la vista amb els seus estils i provar-ho. Si la pàgina és privada, també comprovem que passi pel middleware que toca.

## 8. Usuaris i credencials de prova

El fitxer `src/sql/dataBase.sql` crea uns usuaris de prova:

| Usuari | Correu | Rol | Contrasenya |
|---|---|---|---|
| `admin` | `admin@volteta.cat` | Administrador | `1234` |
| `laura` | `laura@example.com` | Usuari | `1234` |
| `marc` | `marc@example.com` | Usuari | `1234` |

Aquestes dades només són per fer proves, no per a un entorn real amb usuaris.

## 9. Git, branques i manera de treballar

Hem utilitzat **GitHub** com a repositori comú. La branca `develop` ens ha servit per integrar el treball i hem utilitzat branques de feina (`fear-[nom]`) per desenvolupar funcionalitats sense tocar directament el treball dels altres.

El funcionament que hem seguit és fer els canvis a la branca corresponent, provar-los, fer `commit` amb un missatge que expliqui què s'ha canviat i després integrar-los amb la resta. Quan hi havia canvis simultanis, havíem de fer `pull` i resoldre els conflictes abans de continuar.

### Llistat de branques del projecte

A continuació es detallen les branques que hem creat al repositori (tant les locals com les remotes) i la funcionalitat que s'ha desenvolupat a cadascuna:

**Branques principals:**
- `main`: És la branca principal on es troba la versió estable i definitiva del projecte que s'avalua.
- `develop`: És la branca d'integració on hem anat ajuntant (fent merge) totes les funcionalitats abans de passar-les a `main`.

**Branques de funcionalitats (`fear-*`):**
- `fear-AdminComments`: Desenvolupament del panell d'administració per moderar els comentaris dels usuaris.
- `fear-AdminReservations`: Creació del panell de gestió de reserves per a l'administrador.
- `fear-AdminUsers`: Creació del panell de gestió d'usuaris (canvi de rol i eliminació).
- `fear-ApiBicyles`: Desenvolupament de l'API per consultar l'estoc de bicicletes.
- `fear-ApiRepair`: Desenvolupament de l'API per confirmar la reparació de bicicletes.
- `fear-Incidencies`: Creació del sistema de report i visualització d'incidències (usuari).
- `fear-Intro`: Creació de la pàgina d'inici i la portada inicial de la web.
- `fear-Privacy`: Creació de la pàgina de Política de Privacitat.
- `fear-SignIn`: Implementació del sistema d'inici de sessió i validació d'usuaris.
- `fear-about` / `fear-aboutUs`: Desenvolupament de la pàgina "Sobre nosaltres".
- `fear-adminBicycles`: Creació del panell de gestió de bicicletes (CRUD).
- `fear-adminIncidences`: Creació del panell de gestió d'incidències per a l'administrador.
- `fear-bd`: Configuració inicial i creació de l'esquema de la base de dades (SQL).
- `fear-bicycle`: Creació del catàleg de bicicletes, els filtres i la seva vista.
- `fear-cancellation`: Sistema per sol·licitar la cancel·lació d'una reserva.
- `fear-container`: Configuració del contenidor de dependències (Container.php).
- `fear-docker`: Creació dels fitxers de configuració de Docker (Dockerfile i compose).
- `fear-footer`: Maquetació i estils del peu de pàgina (footer).
- `fear-gallery`: Implementació de la galeria d'imatges i el seu carrusel.
- `fear-header`: Creació de la barra de navegació superior (header) i menú desplegable.
- `fear-leaf`: Implementació dels mapes i punts d'interès amb la llibreria Leaflet.
- `fear-legality`: Creació de la pàgina d'Avís Legal.
- `fear-logout`: Funcionalitat per tancar la sessió de l'usuari de forma segura.
- `fear-profile`: Pàgina de perfil d'usuari i pujada d'imatge d'avatar.
- `fear-rates`: Maquetació de la pàgina de tarifes de lloguer.
- `fear-rating`: Sistema de valoracions per part dels usuaris (estrelles i comentaris).
- `fear-rentalHistory`: Creació de l'historial de lloguers de l'usuari.
- `fear-reservation`: Procés inicial de creació d'una reserva.
- `fear-saveReservation`: Lògica per desar la reserva a la base de dades i confirmar-la.
- `fear-signUp`: Sistema de registre de nous usuaris.
- `fear-webCarbon`: Integració de la pàgina de petjada de carboni i calculadora.

## 10. Estat actual del projecte

En el codi lliurat hi ha implementacions per a:

- Catàleg de bicicletes i filtres.
- Tarifes, galeria i informació de Volteta.
- Registre, inici de sessió, tancament de sessió i perfil (amb webcam).
- Reserva de bicicleta amb comprovació de disponibilitat per dates.
- Historial de lloguers i sol·licitud de cancel·lacions.
- Formulari de valoracions.
- API REST (consulta d'estoc, bicicletes espatllades i confirmació de reparacions).
- Sistema de report i gestió d'incidències.
- Visualització de punts d'interès amb mapes de Leaflet.
- Apartats d'administració de bicicletes, reserves, comentaris, usuaris i incidències.

Que existeixi el codi no vol dir que totes les opcions estiguin completament provades. Abans de l'entrega volem comprovar especialment els fluxos de reserves, valoracions, administració i la integració de l'API.

## 11. Desplegament

Tenim tres maneres de desplegar el projecte: en local (per desenvolupar), en un servidor d'allotjament web tradicional (Dinahosting) i en un servidor al núvol (AWS). **Actualment, el domini principal apunta a Dinahosting, però tenim una còpia totalment funcional a AWS.**

### Desplegament local amb Docker

Per desplegar la web en local fem servir el `Dockerfile`, que prepara una imatge amb **PHP 8.5 i Apache**, i el fitxer `deploy/docker/compose.yaml`, que posa en marxa dos serveis: `web` i `db` (MySQL 8.4).

La web es comunica amb MySQL mitjançant el nom del servei `db`, no amb `localhost`. Les dades de la base de dades i les imatges de perfil es desen en volums per conservar-les quan es reinicien els contenidors.

Quan fem un canvi al codi PHP, CSS o a les vistes, si el contenidor està utilitzant una imatge ja creada, **cal reconstruir o actualitzar la imatge** perquè els canvis hi apareguin. Això és important perquè ens va fer confondre alguna vegada els fitxers locals amb els que realment estaven executant-se.

### Desplegament a Producció (Dinahosting)

Per publicar la web en un entorn real, hem fet servir el servei d'allotjament **Dinahosting**. 

**URL del projecte:** [p2.jhernandezdeharo.cat](http://p2.jhernandezdeharo.cat)
[p2.linxet.cat](http://p2.linxet.cat)
[p2.projectesraul2daw.cat](http://p2.projectesraul2daw.cat)

Aquests són els passos que hem seguit per configurar-ho tot:

1. **Creació del subdomini:** 
   - Entrem al panell de Dinahosting.
   - Anem a l'apartat de **Dominis** -> **Subdominis**.
   - Creem el subdomini `p2` (quedant com `p2.jhernandezdeharo.cat`).
2. **Configuració de la versió de PHP:**
   - Des del panell de Dinahosting, anem a l'apartat de **PHP**.
   - Seleccionem la versió **PHP 8.4** perquè sigui compatible amb el nostre codi i evitar conflictes més endavant.
3. **Creació de la Base de Dades:**
   - Ens dirigim a l'apartat de **Bases de dades** del panell.
   - La creem amb les dades necessàries (usuari, contrasenya, nom de la BD).
   - Un cop creada, accedim al **phpMyAdmin** i hi importem el fitxer `src/sql/dataBase.sql` per tenir les taules i les dades inicials.
4. **Pujada dels fitxers via `rsync`:**
   - Obrim la nostra terminal local i executem la comanda per sincronitzar el nostre projecte amb el servidor (excloent el `.git` i els fitxers d'entorn locals):
   ```bash
   rsync -avz --exclude '.git' --exclude 'deploy/docker/.env' ./ jhernandezdeharo@hl1695.dinaserver.com:~/p2/
   ```
5. **Configuració de la connexió a la Base de Dades (SSH):**
   - Entrem al servidor per SSH.
   - Obrim el fitxer `src/config.php`.
   - Modifiquem l'usuari, la contrasenya i el servidor (normalment `localhost`) perquè corresponguin a les dades de la base de dades que hem creat a Dinahosting.
6. **Accés final:**
   - Finalment, accedim a la pàgina web (`p2.jhernandezdeharo.cat`) i comprovem que tot funciona correctament.

### Desplegament al Núvol (AWS EC2)

Addicionalment, hem desplegat l'aplicació en una instància d'Amazon Web Services (EC2) per complir amb els requisits de la Fase 2 (implantació en servidor d'aplicacions). 

**IP pública de la instància:** `http://52.201.207.161:8080/`

Aquests són els passos que hem seguit per configurar-ho tot:

1. **Preparació de la instància:** 
   - Connexió per SSH, actualització del sistema i instal·lació de Docker, Docker Compose i Git.
   ```bash
   sudo apt update && sudo apt upgrade -y
   sudo apt install docker.io docker-compose git -y
   sudo usermod -aG docker $USER
   ```
2. **Clonar el projecte:** 
   - Descarreguem el codi des de GitHub.
   ```bash
   git clone https://EL_TEU_TOKEN@github.com/ABP-2n-DAW-26-27/P2-Padern-Osuna-Hernandez.git
   cd P2-Padern-Osuna-Hernandez
   ```
3. **Configurar l'entorn:** 
   - Creem el fitxer `.env` a la carpeta `deploy/docker` i configurem les contrasenyes de la base de dades.
   ```bash
   cp deploy/docker/.env.example deploy/docker/.env
   nano deploy/docker/.env
   ```
   - Configurem `APP_IMAGE` amb el nom de la nostra imatge de Docker Hub.
   ```env
   APP_IMAGE=jhernandezdeharoo/volteta:2.0
   MYSQL_PASSWORD=LaTevaContrasenya
   MYSQL_ROOT_PASSWORD=LaTevaContrasenyaRoot
   ```
4. **Construir la imatge de Docker:** 
   - Utilitzem el `Dockerfile` per crear la imatge.
   ```bash
   sudo docker build -t volteta:2.0 .
   ```
5. **Pujar la imatge a Docker Hub:** 
   - Per tenir una còpia al núvol.
   ```bash
   sudo docker login
   sudo docker tag volteta:2.0 jhernandezdeharoo/volteta:2.0
   sudo docker push jhernandezdeharoo/volteta:2.0
   ```
6. **Engegar el Docker Compose:**
   - Ens dirigim a la carpeta del compose i aixequem els serveis (netejant volums previs si cal).
   ```bash
   cd deploy/docker
   sudo docker compose down -v
   sudo docker compose up -d
   ```
   - Comprovem que els contenidors estiguin engegats.
   ```bash
   sudo docker compose ps
   ```
7. **Configurar el tallafoc (Security Group):** 
   - A la consola d'AWS, obrim el port 8080 per permetre l'accés des d'internet.
   - **Type:** Custom TCP
   - **Port range:** 8080
   - **Source:** Anywhere (0.0.0.0/0)
  
8. **Comprovem que podem accedir a la web desplegada** 

   - Això ho farem a partir de la ip elàstica de la nostra instància i el port utilitzat.

## 12. Decisions tècniques que hem pres

**Separar models, controladors i vistes.** Al principi semblava que era més feina crear diversos fitxers, però ajuda a tenir el codi endreçat i a saber on buscar quan alguna cosa falla.

**Fer servir PDO i consultes preparades.** Així podem passar les dades dels formularis com a paràmetres i evitem posar directament els valors dins de l'SQL.

**Utilitzar sessions i middleware.** El catàleg és públic, però per entrar al perfil, l'historial o les zones d'administració s'han de fer comprovacions d'accés. No volíem que qualsevol visitant pogués entrar a dades que no li corresponen.

**Comprovar les reserves per franges horàries.** No n'hi ha prou amb saber si una bicicleta existeix: també s'ha de comprovar que no estigui reservada durant les hores escollides.

**Fer servir Docker.** Ens ajuda a compartir un entorn semblant entre els membres del grup, encara que cada persona treballi des del seu ordinador.

**Implementació de l'API REST:** Hem creat controladors específics (`ctrlApiStock`, `ctrlApiBroken`, `ctrlApiRepair`) que retornen dades en format JSON, permetent que el frontend consulti l'estoc i gestioni les reparacions de forma asíncrona.

**Integració de Leaflet:** Hem utilitzat aquesta llibreria de mapes per mostrar els punts d'interès de la zona de manera interactiva, carregant les dades des de la base de dades.

## 13. Problemes i incidències durant el desenvolupament

Aquesta és una de les parts on més hem après perquè, quan treballes en grup, no sempre funciona tot a la primera.

**Conflictes amb Git.** En algun moment, en intentar fer `git pull origin develop`, Git ens avisava que la branca local i la remota tenien commits diferents i que havíem d'indicar com combinar-los. Vam haver d'entendre la diferència entre fer un `merge` i simplement baixar canvis abans de continuar treballant.

**Funcions duplicades en controladors.** També ens vam trobar un error de PHP del tipus `Cannot redeclare function...`. La causa era que en un controlador d'usuaris s'havia definit una funció amb el mateix nom que una d'un controlador de reserves. Ho vam revisar i vam corregir el nom de la funció, perquè PHP no pot carregar dues declaracions amb el mateix nom.

**Canvis de codi que no es veien amb Docker.** Una altra dificultat va ser que, després de modificar fitxers, no sempre vèiem els canvis a la web. Vam comprovar que el contenidor podia estar utilitzant una imatge anterior i que havíem de tenir clar quina versió estàvem executant.

**Adaptar el menú als mòbils.** Amb el header, en ordinador els enllaços quedaven bé, però quan obríem el menú en una pantalla petita es desplaçaven o s'alineaven malament. Vam haver de revisar els `margin-left`, els `justify-content` i les media queries perquè l'estil d'escriptori no afectés el desplegable del mòbil.

**Avisos de sessions (Headers already sent).** Ens va passar que el sistema no iniciava la sessió de l'usuari perquè hi havia espais en blanc invisibles o caràcters estranys abans de l'etiqueta `<?php` en alguns controladors. Ens va fer perdre una estona, però vam aprendre que el codi PHP ha de començar sempre net i sense espais previs.

**Recàrrega de pàgina i formularis (F5).** Quan recarregàvem una pàgina després d'enviar un formulari (per exemple, una reserva o un comentari), aquest s'enviava per duplicat. Es va solucionar aplicant el patró *Post/Redirect/Get* (PRG) i utilitzant redireccions per netejar l'estat del navegador.

**Consum de l'API des del frontend:** Inicialment, la reserva no consumia l'API. Vam haver de modificar el JavaScript (`reservation.js`) perquè fes una crida `fetch()` a `?r=api-stock` i omplís el desplegable de bicicletes dinàmicament.

## 14. Què milloraríem

Si tinguéssim més temps, ens agradaria fer més proves de tots els casos possibles, sobretot quan els usuaris introdueixen dades incorrectes o intenten fer accions que no els pertoquen. També revisaríem els estils de totes les pantalles perquè siguin igual de còmodes al mòbil, i acabaríem de verificar totes les funcionalitats que demana l'enunciat.

El que més ens emportem del projecte és haver treballat amb un web que no és només HTML: hem hagut de relacionar formularis, PHP, base de dades, sessions, Git i Docker, i també coordinar-nos entre tres persones.

## 15. Aspectes Ambientals, Socials i de Governança (ASG)

Hem volgut que el projecte no només sigui una eina funcional, sinó que també tingui un impacte positiu i segueixi unes bones pràctiques de desenvolupament sostenible.

- **Optimització del codi i eficiència:** Hem evitat l'ús de llibreries externes pesades (com frameworks de JavaScript grans) i hem utilitzat JavaScript pur i CSS modern (Flexbox, Grid). Això redueix el temps de càrrega i, per tant, el consum energètic dels servidors i dels dispositius dels usuaris.
- **Accessibilitat universal (ODS 3 i 10):** Hem intentat dissenyar una interfície clara, amb contrasts de colors adequats i formularis senzills, perquè persones amb diferents nivells de capacitat visual o digital puguin fer servir el servei.
- **Foment de la mobilitat sostenible (ODS 11):** El nucli del projecte és la promoció de la bicicleta com a alternativa al vehicle privat, contribuint a tenir ciutats més netes i amb menys emissions.
- **Transparència:** Hem creat una pàgina específica on s'explica la petjada de carboni del servei i es consciencia l'usuari sobre la importància de reduir emissions.