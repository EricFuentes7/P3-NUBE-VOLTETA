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

**Sense iniciar sessió**, un visitant pot entrar a la pàgina principal, consultar el catàleg de bicicletes, els preus i tarifes, la galeria i la informació del projecte.

**Amb un compte d'usuari**, es pot registrar, iniciar sessió, consultar el perfil, escollir una bicicleta, seleccionar la data i la tarifa, fer una reserva, veure l'historial i demanar una cancel·lació. També hi ha una pàgina per valorar una reserva.

**L'administrador** disposa d'apartats separats per gestionar bicicletes, revisar reserves i cancel·lacions, gestionar usuaris i moderar comentaris.

Al document inicial també es demana poder descarregar les reserves en PDF, afegir-les a un calendari (ICS) i consultar la petjada de carboni. Al codi hi ha un JavaScript relacionat amb les opcions PDF/ICS de la reserva, però abans de donar aquestes funcionalitats per acabades convé provar-les en el navegador. No hem pogut confirmar en el ZIP una funcionalitat específica de petjada de carboni.

## 3. Qui som i com ens hem organitzat

Som **Emma Padern, Raúl Osuna i José Hernández**. Hem treballat amb un repositori compartit i diferents branques per no estar modificant tots la mateixa part alhora.

**Repartiment de tasques (acabar de concretar entre nosaltres abans de lliurar):**

- **Emma:** 
    - Docker
    - Bicycle
    - Rental History
    - Gallery 
    - Sign in 
    - Reservation 
    - Index
    - Admin reservation
    - Figma
    - Admin users

- **Raúl:** 
    - Docker
    - Rates
    - About us 
    - Admin bicicletes
    - Footer
    - Save Reservation
    - Figma
    - Admin Navigation

- **José:** 
    - Docker
    - Header
    - Logout
    - Cancellation
    - Profile
    - Rating
    - Sign up 
    - Admin comments
    - Figma

- **En comú:** revisió del funcionament, proves, resolució de conflictes i integració dels canvis.

No volem atribuir-nos feina que no hàgim fet: aquest apartat s'ha d'acabar d'omplir segons el repartiment real.

## 4. Tecnologies i eines

- **PHP:** lògica de l'aplicació, controladors i gestió de formularis.
- **MySQL:** base de dades d'usuaris, bicicletes, tarifes, reserves i valoracions.
- **PDO:** connexió a MySQL i consultes preparades.
- **HTML, CSS i JavaScript:** estructura, disseny, formularis i interacció de la web.
- **Bootstrap:** utilitzat en algunes pantalles per ajudar amb els estils.
- **Emeset:** estructura de peticions i respostes que fem servir al projecte.
- **Docker i Docker Compose:** posar en marxa la web i la base de dades amb contenidors.
- **Git i GitHub:** compartir els canvis del grup i gestionar les branques.

## 5. Com està organitzat el projecte

Hem seguit una estructura semblant al patró **MVC**, per separar les consultes a la base de dades de la lògica PHP i de les pàgines que veu l'usuari.

```text
P2-Padern-Osuna-Hernandez/
├── public/
│   ├── index.php          # Rutes i punt d'entrada
│   ├── css/               # Estils
│   ├── js/                # JavaScript
│   └── Images/            # Imatges del projecte
├── src/
│   ├── controllers/       # Lògica de cada pàgina o acció
│   ├── Models/            # Consultes a MySQL
│   ├── views/             # HTML i parts visuals
│   ├── middleware/        # Comprovacions d'accés
│   ├── Emeset/            # Classes de Request, Response, etc.
│   ├── sql/dataBase.sql   # Taules i dades inicials
│   ├── Container.php      # Accés als models
│   └── config.php         # Configuració de BD
├── deploy/docker/         # Docker Compose i exemple d'entorn
├── Dockerfile
└── README.md
```

Per exemple, quan algú entra al catàleg, `public/index.php` identifica la ruta `r=bicycle` i crida `ctrlBicycle.php`. El controlador obté les bicicletes des del model i passa les dades a la vista `bicycle.php`. Ho hem fet separat perquè, si hem de canviar una consulta o un detall visual, no cal tocar tot el projecte.

## 6. Què necessites per executar-lo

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

### Base de dades

La configuració de Docker crea la base de dades **`volteta`** i executa `src/sql/dataBase.sql` automàticament **la primera vegada que es crea el volum buit de MySQL**. Aquest fitxer defineix les taules principals i incorpora dades de prova.

Si el volum ja existia, els canvis posteriors al SQL **no s'apliquen automàticament**. S'haurà d'importar el SQL manualment o preparar una actualització de la base de dades. No eliminis el volum per provar-ho sense fer còpia de les dades, perquè es perdrien.

### Si volem afegir una funcionalitat

Normalment seguim aquests passos: crear o modificar el mètode del model si cal consultar MySQL, preparar el controlador, afegir la ruta a `public/index.php`, fer la vista amb els seus estils i provar-ho. Si la pàgina és privada, també comprovem que passi pel middleware que toca.

## 7. Usuaris i credencials de prova

El fitxer `src/sql/dataBase.sql` crea uns usuaris de prova:

| Usuari | Correu | Rol |
|---|---|---|
| `admin` | `admin@volteta.cat` | Administrador |
| `laura` | `laura@example.com` | Usuari |
| `marc` | `marc@example.com` | Usuari |

**Contrasenya de prova:** [confirmar amb l'equip la contrasenya d'aquests usuaris abans de publicar el README]. Al SQL les contrasenyes estan desades com a hashes i no és correcte inventar-ne una. Aquestes dades només són per fer proves, no per a un entorn real amb usuaris.

## 8. Git, branques i manera de treballar

Hem utilitzat **GitHub** com a repositori comú. La branca `develop` ens ha servit per integrar el treball i hem utilitzat branques de feina per desenvolupar funcionalitats sense tocar directament el treball dels altres.

El funcionament que hem seguit és fer els canvis a la branca corresponent, provar-los, fer `commit` amb un missatge que expliqui què s'ha canviat i després integrar-los amb la resta. Quan hi havia canvis simultanis, havíem de fer `pull` i resoldre els conflictes abans de continuar.

**Abans del lliurament:** revisar que tot estigui integrat, passar la versió definitiva a **`main`** i crear una etiqueta de versió, per exemple **`v1.0`**, perquè és el que demana l'apartat d'entrega. Que el ZIP tingui el codi no significa que ja estigui publicat i etiquetat a `main`.

## 9. Estat actual del projecte

En el codi lliurat hi ha implementacions per a:

- Catàleg de bicicletes i filtres.
- Tarifes, galeria i informació de Volteta.
- Registre, inici de sessió, tancament de sessió i perfil.
- Reserva de bicicleta amb comprovació de disponibilitat per dates.
- Historial de lloguers i sol·licitud de cancel·lacions.
- Formulari de valoracions.
- Apartats d'administració de bicicletes, reserves, comentaris i usuaris.

Que existeixi el codi no vol dir que totes les opcions estiguin completament provades. Abans de l'entrega volem comprovar especialment els fluxos de reserves, valoracions i administració, i les funcionalitats de PDF/ICS que es demanen a l'enunciat.

## 10. Desplegament

Per desplegar la web fem servir el `Dockerfile`, que prepara una imatge amb **PHP 8.5 i Apache**, i el fitxer `deploy/docker/compose.yaml`, que posa en marxa dos serveis: `web` i `db` (MySQL 8.4).

La web es comunica amb MySQL mitjançant el nom del servei `db`, no amb `localhost`. Les dades de la base de dades i les imatges de perfil es desen en volums per conservar-les quan es reinicien els contenidors.

Quan fem un canvi al codi PHP, CSS o a les vistes, si el contenidor està utilitzant una imatge ja creada, **cal reconstruir o actualitzar la imatge** perquè els canvis hi apareguin. Això és important perquè ens va fer confondre alguna vegada els fitxers locals amb els que realment estaven executant-se.

## 11. Decisions tècniques que hem pres

**Separar models, controladors i vistes.** Al principi semblava que era més feina crear diversos fitxers, però ajuda a tenir el codi endreçat i a saber on buscar quan alguna cosa falla.

**Fer servir PDO i consultes preparades.** Així podem passar les dades dels formularis com a paràmetres i evitem posar directament els valors dins de l'SQL.

**Utilitzar sessions i middleware.** El catàleg és públic, però per entrar al perfil, l'historial o les zones d'administració s'han de fer comprovacions d'accés. No volíem que qualsevol visitant pogués entrar a dades que no li corresponen.

**Comprovar les reserves per franges horàries.** No n'hi ha prou amb saber si una bicicleta existeix: també s'ha de comprovar que no estigui reservada durant les hores escollides.

**Fer servir Docker.** Ens ajuda a compartir un entorn semblant entre els membres del grup, encara que cada persona treballi des del seu ordinador.

## 12. Problemes i incidències durant el desenvolupament

Aquesta és una de les parts on més hem après perquè, quan treballes en grup, no sempre funciona tot a la primera.

**Conflictes amb Git.** En algun moment, en intentar fer `git pull origin develop`, Git ens avisava que la branca local i la remota tenien commits diferents i que havíem d'indicar com combinar-los. Vam haver d'entendre la diferència entre fer un `merge` i simplement baixar canvis abans de continuar treballant.

**Funcions duplicades en controladors.** També ens vam trobar un error de PHP del tipus `Cannot redeclare function...`. La causa era que en un controlador d'usuaris s'havia definit una funció amb el mateix nom que una d'un controlador de reserves. Ho vam revisar i vam corregir el nom de la funció, perquè PHP no pot carregar dues declaracions amb el mateix nom.

**Canvis de codi que no es veien amb Docker.** Una altra dificultat va ser que, després de modificar fitxers, no sempre vèiem els canvis a la web. Vam comprovar que el contenidor podia estar utilitzant una imatge anterior i que havíem de tenir clar quina versió estàvem executant.

**Adaptar el menú als mòbils.** Amb el header, en ordinador els enllaços quedaven bé, però quan obríem el menú en una pantalla petita es desplaçaven o s'alineaven malament. Vam haver de revisar els `margin-left`, els `justify-content` i les media queries perquè l'estil d'escriptori no afectés el desplegable del mòbil.

**Altres incidències per completar, només si realment ens han passat:** [afegir un problema amb la base de dades, les dates de les reserves o els permisos de les imatges, explicant què passava i com ho vau solucionar].

## 13. Què milloraríem

Si tinguéssim més temps, ens agradaria fer més proves de tots els casos possibles, sobretot quan els usuaris introdueixen dades incorrectes o intenten fer accions que no els pertoquen. També revisaríem els estils de totes les pantalles perquè siguin igual de còmodes al mòbil, i acabaríem de verificar totes les funcionalitats que demana l'enunciat.

El que més ens emportem del projecte és haver treballat amb un web que no és només HTML: hem hagut de relacionar formularis, PHP, base de dades, sessions, Git i Docker, i també coordinar-nos entre tres persones.

---

### Comprovacions finals abans d'entregar

- [ ] Confirmar el repartiment real de tasques i completar l'apartat 3.
- [ ] Confirmar les contrasenyes dels comptes de prova i publicar-les només si són exclusives de desenvolupament.
- [ ] Revisar PDF, ICS i la petjada de carboni i indicar-ne l'estat real.
- [ ] Provar el flux complet de reserves, valoracions i administració.
- [ ] Revisar que `main` tingui la versió que s'avaluarà.
- [ ] Crear l'etiqueta de versió (`v1.0` o la que decidiu).
- [ ] Substituir el `README.md` actual pel definitiu, amb la informació contrastada.
