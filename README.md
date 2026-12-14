<div align="center">

# 📘 DeGrade

**Vienkāršs e-žurnāls skolām: skolotāji izliek atzīmes, skolēni tās redz.**

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-8-646CFF?logo=vite&logoColor=white)
![Datubāze](https://img.shields.io/badge/PostgreSQL-336791?logo=postgresql&logoColor=white)

</div>

---

## ✨ Ko lietotne dara

DeGrade ir Laravel lietotne ar divām lomām: **skolotājs** un **skolēns**.

| 👩‍🏫 Skolotājs | 🎒 Skolēns |
|---|---|
| Redz savas skolas grupas un kopsavilkumu | Redz tikai savas atzīmes |
| Izveido jaunas grupas | Redz vidējo atzīmi un kavējumus |
| Atver grupas žurnālu un izvēlas priekšmetu | Atzīmes sakārtotas pa priekšmetiem |
| Ar **vienu klikšķi** izliek atzīmi 1–10 vai kavējumu `n` | Katrai atzīmei redzams izlikšanas datums |
| Labo un dzēš atzīmes | |
| Pievieno un dzēš priekšmetus | |

**Atzīmju sistēma**

- Atzīme ir skaitlis no **1 līdz 10**.
- Burts **`n`** nozīmē **kavējumu**. Kavējums netiek ieskaitīts vidējā atzīmē, bet tiek skaitīts atsevišķi.
- Krāsas: 🟢 8–10, 🟡 5–7, 🔴 1–4, ⚪ `n`.

---

## 🧰 Kas nepieciešams

Pirms sākšanas datorā jābūt uzstādītam:

| Programma | Versija | Pārbaude |
|---|---|---|
| PHP | 8.3 vai jaunāka | `php -v` |
| Composer | 2.x | `composer -V` |
| Node.js un npm | 20 vai jaunāka | `node -v` |
| Datubāze | PostgreSQL 14 vai jaunāka | `psql --version` |

> 💡 **Windows lietotājiem:** vienkāršākais veids ir [Laravel Herd](https://herd.laravel.com), kas uzstāda PHP un Composer vienā reizē. Der arī XAMPP vai Laragon.

---

## 🚀 Palaišana soli pa solim

### 1. Lejupielādē projektu

```bash
git clone https://github.com/manance/DeGrade DeGrade
cd DeGrade
```

Ja projekts ir zip failā, izpako to un atver termināli projekta mapē.

### 2. Uzstādi PHP paketes

```bash
composer install
```

### 3. Izveido `.env` failu un atslēgu

```bash
cp .env.example .env        # Windows PowerShell: copy .env.example .env
php artisan key:generate
```

### 4. Sagatavo PostgreSQL datubāzi

Lietotne glabā datus PostgreSQL datubāzē. Tai vajag **datubāzi**, **lietotāju** un **paroli**. Paroli tu izdomā pats. To nekur nevar "uzzināt", to iestata, kad izveido lietotāju.

#### 4.1. Uzstādi PostgreSQL (ja vēl nav)

| Sistēma | Kā uzstādīt |
|---|---|
| **Windows** | Lejupielādē instalētāju no [postgresql.org/download/windows](https://www.postgresql.org/download/windows/) un palaid. **Instalēšanas laikā tiks prasīts, lai izdomā paroli lietotājam `postgres`. Uzraksti to un saglabā!** Ports paliek `5432`. |
| **macOS** | `brew install postgresql@17`, tad `brew services start postgresql@17` |
| **Ubuntu / Debian** | `sudo apt install postgresql postgresql-contrib`, tad `sudo systemctl start postgresql` |

> 💡 Ja Windows instalētājs jau prasīja paroli, vari izmantot to pašu `postgres` lietotāju un tālāk lasīt no **4.3.** punkta. Tomēr drošāk ir izveidot atsevišķu lietotāju savai lietotnei (4.2.).

#### 4.2. Izveido lietotāju ar paroli un datubāzi

Izvēlies **vienu** no veidiem.

<details open>
<summary><b>A variants: ar komandrindu (psql)</b></summary>

**1. Atver psql**

| Sistēma | Komanda |
|---|---|
| Windows | Sākuma izvēlnē atrodi **SQL Shell (psql)**. Visus jautājumus apstiprini ar `Enter` (server, database, port, username paliek noklusētie), bet pie **Password** ieraksti `postgres` lietotāja paroli no instalēšanas. |
| macOS | `psql postgres` |
| Ubuntu / Debian | `sudo -u postgres psql` |

Kad redzi uzvedni `postgres=#`, esi iekšā.

**2. Izveido lietotāju ar paroli un datubāzi**

```sql
CREATE USER degrade_user WITH PASSWORD 'IzdomaJaunuParoli123';
CREATE DATABASE degrade OWNER degrade_user;
```

Šeit:

- `degrade_user` ir lietotāja vārds (vari izvēlēties citu),
- `IzdomaJaunuParoli123` ir **tava jaunā parole**. Nomaini to uz savu un iegaumē,
- `degrade` ir datubāzes nosaukums.

Abām komandām jāatbild `CREATE ROLE` un `CREATE DATABASE`. Ja kāda beidzas ar kļūdu, pārbaudi, vai rindas beigās ir semikols `;`.

**3. Iziet no psql**

```sql
\q
```

</details>

<details>
<summary><b>B variants: ar pgAdmin (grafiskā programma)</b></summary>

pgAdmin tiek uzstādīts kopā ar PostgreSQL Windows instalētājā.

1. Atver **pgAdmin** un pieslēdzies serverim (prasīs `postgres` paroli no instalēšanas).
2. Kreisajā pusē: **Login/Group Roles** → labais klikšķis → **Create** → **Login/Group Role…**
3. Cilnē **General** ieraksti vārdu, piemēram, `degrade_user`.
4. Cilnē **Definition** ieraksti **savu jauno paroli** laukā *Password*.
5. Cilnē **Privileges** ieslēdz **Can login?** un saglabā ar **Save**.
6. Tad **Databases** → labais klikšķis → **Create** → **Database…**
7. Ieraksti nosaukumu `degrade`, laukā **Owner** izvēlies `degrade_user` un spied **Save**.

</details>

#### 4.3. Ieraksti paroli `.env` failā

Atver projekta mapē failu `.env` un nomaini datubāzes rindas:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=degrade
DB_USERNAME=degrade_user
DB_PASSWORD=IzdomaJaunuParoli123
```

- `DB_USERNAME` un `DB_PASSWORD` ir tie paši, ko izveidoji 4.2. solī.
- Ja parolē ir speciālās rakstzīmes (`#`, `$`, atstarpe, `"`), ieliec to pēdiņās: `DB_PASSWORD="Man#Parole$1"`.
- Ja izmantoji `postgres` lietotāju, ieraksti `DB_USERNAME=postgres` un tā paroli.
- Pārliecinies, ka PHP ir ieslēgts paplašinājums `pdo_pgsql` (to var pārbaudīt ar `php -m | grep pgsql`, Windows PowerShell: `php -m | findstr pgsql`).

#### 4.4. Pārbaudi savienojumu

```bash
php artisan migrate:status
```

Ja redzi tabulu vai ziņojumu, ka migrāciju tabula vēl nav izveidota, savienojums darbojas. Ja redzi kļūdu `password authentication failed`, parole `.env` failā neatbilst tai, ko iestatīji datubāzē.

#### 4.5. Aizmirsi paroli vai nomaini to?

Ja tev ir pieeja psql kā `postgres` lietotājam (4.2. soļa **A variants**), jaunu paroli lietotājam var iestatīt šādi:

```sql
ALTER USER degrade_user WITH PASSWORD 'JaunaParole456';
```

Pēc tam to pašu jauno paroli ieraksti `.env` failā un izpildi:

```bash
php artisan config:clear
```

> ⚠️ Ja esi aizmirsis arī paša `postgres` lietotāja paroli, vienkāršākais risinājums ir PostgreSQL pārinstalēšana (jaunai instalācijai paroli iestata no jauna). Kamēr tev nav svarīgu datu, tas ir drošākais veids.

### 5. Izveido tabulas un sākuma datus

```bash
php artisan migrate:fresh --seed
```

Šī komanda izveido visas tabulas un ieraksta sākuma datus:

- 2 skolas: *Rīgas 1. vidusskola* un *Valmieras tehnikums*,
- katrai skolai grupas `10.a`, `10.b`, `11.a`,
- priekšmetus: Matemātika, Latviešu valoda, Angļu valoda, Fizika, Informātika, Vēsture.

> ⚠️ Bez šī soļa reģistrācijas formā nebūs, ko izvēlēties pie skolas un grupas.

### 6. Uzstādi interfeisa paketes

```bash
npm install
```

### 7. Palaid lietotni

Vienkāršākais veids ir viena komanda, kas palaiž gan serveri, gan Vite:

```bash
composer run dev
```

Ja tā nestrādā, atver **divus termināļus**:

```bash
# 1. terminālis
php artisan serve

# 2. terminālis
npm run dev
```

Atver pārlūkā: **http://localhost:8000** 🎉

> Ja gribi tikai pārbaudīt lietotni bez izstrādes režīma, vienreiz izpildi `npm run build` un palaid tikai `php artisan serve`.

---

## 🧭 Kā to lietot

### Pirmā reize (ieteicamā secība)

1. **Reģistrējies kā skolotājs.** Atver `/register`, izvēlies **Skolotājs**, aizpildi datus un izvēlies skolu.
2. Tu nonāksi sadaļā **Grupas**. Ja vajag, izveido jaunu grupu labajā pusē.
3. Sadaļā **Priekšmeti** pārbaudi priekšmetu sarakstu vai pievieno savu.
4. Atver citu pārlūku vai privāto logu un **reģistrējies kā skolēns**. Izvēlies to pašu skolu un kādu grupu.
5. Atgriezies skolotāja kontā, atver grupu un izliec skolēnam atzīmi.
6. Ieej skolēna kontā, un atzīme būs redzama sadaļā **Manas atzīmes**.

### Kā skolotājs izliek atzīmi

```
Grupas → izvēlies grupu → izvēlies priekšmetu (augšējās pogas)
       → pie skolēna spied uz skaitļa 1–10 vai uz "n"
```

- Spied uz jau izliktas atzīmes, lai to **labotu** vai **dzēstu**.
- Spied uz skolēna vārda, lai redzētu visas viņa atzīmes pa priekšmetiem.

### Kādas lietas lietotne neļauj

- Grupu **nevar dzēst**, kamēr tajā ir skolēni (citādi pazustu arī viņu atzīmes).
- Priekšmetu **nevar dzēst**, ja tam jau ir izliktas atzīmes.
- Skolotājs redz un labo **tikai savas skolas** skolēnus.
- Skolēns redz **tikai savas** atzīmes.

---

## 🔧 Kā tas strādā

### Datu struktūra

```
schools ──┬── groups ──── students ──── grades ──── subjects
          │                  │            │
          └── teachers       └── users ───┘ (teacher_id → teachers)
                                  ▲
                                  └── teachers
```

| Tabula | Ko glabā |
|---|---|
| `users` | Vārds, uzvārds, e-pasts, parole un lauks `is_student` (skolēns vai skolotājs) |
| `schools` | Skolas (nosaukums ir unikāls) |
| `groups` | Grupas, kas pieder skolai (nosaukums unikāls skolas ietvaros) |
| `students` | Saista lietotāju ar skolu un grupu |
| `teachers` | Saista lietotāju ar skolu |
| `subjects` | Priekšmeti |
| `grades` | Atzīme (`1`–`10` vai `n`), skolēns, priekšmets un skolotājs, kas to izlika |

### Piekļuves kontrole

Lietotāja loma tiek noteikta ar diviem Gate noteikumiem failā `app/Providers/AppServiceProvider.php`:

- `student` ļauj lapu `/my-grades`,
- `teacher` ļauj visu pārējo (grupas, priekšmeti, atzīmes).

Maršruti tos izmanto ar `->middleware('can:teacher')`. Papildus kontrolieri pārbauda, ka skolotājs strādā tikai ar savas skolas ierakstiem.

### Maršruti

| Metode | Adrese | Kas notiek | Kam |
|---|---|---|---|
| GET | `/` | Pārsūta pēc lomas | visiem |
| GET/POST | `/login` | Ieiet | viesiem |
| GET/POST | `/register` | Reģistrācija | viesiem |
| POST | `/logout` | Iziet | ielogotiem |
| GET | `/my-grades` | Skolēna atzīmes | skolēnam |
| GET | `/groups` | Grupu saraksts | skolotājam |
| POST | `/groups` | Jauna grupa | skolotājam |
| GET | `/groups/{id}` | Grupas žurnāls | skolotājam |
| DELETE | `/groups/{id}` | Dzēst grupu | skolotājam |
| GET | `/students/{id}` | Skolēna atzīmes | skolotājam |
| POST | `/grades` | Izlikt atzīmi | skolotājam |
| GET/PUT/DELETE | `/grades/{id}` | Labot vai dzēst atzīmi | skolotājam |
| GET/POST/DELETE | `/subjects` | Priekšmetu pārvaldība | skolotājam |

### Mapju struktūra

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php       # ieiešana un iziešana
│   │   ├── RegisterController.php   # reģistrācija (skolēns / skolotājs)
│   │   ├── GroupController.php      # grupas un grupas žurnāls
│   │   ├── StudentController.php    # skolēna atzīmju lapa
│   │   ├── SubjectController.php    # priekšmeti
│   │   └── GradeController.php      # atzīmju izlikšana, labošana, dzēšana
│   └── Requests/                    # ievaddatu validācija
├── Models/                          # User, Student, Teacher, School, Group, Subject, Grade
└── Providers/AppServiceProvider.php # Gate noteikumi (lomas)
resources/
├── css/app.css                      # Tailwind iestatījumi un krāsu palete
└── views/
    ├── layouts/app.blade.php        # kopīgais izkārtojums un navigācija
    ├── components/                  # atkārtoti izmantojami elementi (atzīme, taustiņi, ievade)
    ├── auth/  groups/  students/  grades/  subjects/
routes/web.php                       # visi maršruti
database/
├── migrations/                      # tabulu struktūra
└── seeders/DatabaseSeeder.php       # sākuma dati
```

---

## 🩹 Biežākās problēmas

| Problēma | Risinājums |
|---|---|
| **403 pēc reģistrācijas** | Pārbaudi, ka `AppServiceProvider.php` satur `Gate::define('teacher', …)` un `Gate::define('student', …)`. Pēc tam izpildi `php artisan optimize:clear`. |
| Reģistrācijā nav neviena skola | Izpildi `php artisan db:seed`. |
| Studentam nav, ko izvēlēties pie grupas | Vispirms reģistrējies kā skolotājs un izveido grupu, vai palaid `php artisan db:seed`. |
| `Vite manifest not found` | Palaid `npm run dev` vai vienreiz `npm run build`. |
| Lapa bez stiliem (viss balts) | `npm run dev` nav palaists, vai izpildi `npm install`. |
| `could not find driver` | PHP nav ieslēgts `pdo_pgsql` paplašinājums. Atver `php.ini` un noņem `;` rindas `extension=pdo_pgsql` priekšā. |
| `password authentication failed` | `.env` failā `DB_USERNAME` vai `DB_PASSWORD` neatbilst PostgreSQL lietotājam (skat. 4. soli). Pēc labojuma izpildi `php artisan config:clear`. |
| `database "degrade" does not exist` | Datubāze nav izveidota (skat. 4.2. soli) vai `DB_DATABASE` nosaukums `.env` failā ir citāds. |
| `No application encryption key` | Izpildi `php artisan key:generate`. |
| Pēc `.env` izmaiņām nekas nemainās | Izpildi `php artisan config:clear`. |

Detalizētu kļūdas aprakstu vari atrast failā `storage/logs/laravel.log`.

---

## 🧪 Noderīgas komandas

```bash
php artisan route:list            # visi maršruti
php artisan migrate:fresh --seed  # datubāzi uzbūvē no jauna (dzēš visus datus!)
php artisan optimize:clear        # notīra kešatmiņu
php artisan test                  # palaiž testus
```

---

## 🛠️ Izmantotās tehnoloģijas

- [Laravel 13](https://laravel.com): PHP ietvars
- [Blade](https://laravel.com/docs/blade): veidņu sistēma
- [Tailwind CSS 4](https://tailwindcss.com): dizains
- [Vite](https://vitejs.dev): resursu sagatavošana
- PostgreSQL: datubāze

---

<div align="center">

Veidots mācību nolūkos. Veiksmi atzīmju likšanā! 🎓

</div>
