# ARKITEKTURA E PLATFORMËS EVENTHUB

REPUBLIKA E SHQIPËRISË  
UNIVERSITETI POLITEKNIK I TIRANËS  
FAKULTETI I TEKNOLOGJISË SË INFORMACIONIT  
DEPARTAMENTI I INXHINIERISË INFORMATIKE

---

## 1. ARKITEKTURA E PLATFORMËS

### 1.1 Skema e Arkitekturës së Platformës

```
┌─────────────────────────────────────────────────────────────────┐
│                    PRESENTATION LAYER                            │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐            │
│  │   Browser   │  │   Mobile    │  │   Tablet    │            │
│  │   (Client)  │  │   (Client)  │  │   (Client)  │            │
│  └──────┬──────┘  └──────┬──────┘  └──────┬──────┘            │
│         │                 │                 │                    │
│         └─────────────────┴─────────────────┘                    │
│                            │                                     │
│                    HTTP/HTTPS Requests                           │
└────────────────────────────┼─────────────────────────────────────┘
                             │
┌────────────────────────────┼─────────────────────────────────────┐
│                    APPLICATION LAYER                              │
│                            │                                     │
│  ┌──────────────────────────────────────────────────────┐       │
│  │              CONTROLLERS                              │       │
│  │  ┌────────────┐ ┌────────────┐ ┌────────────┐       │       │
│  │  │   Auth     │ │   Event    │ │   Admin    │       │       │
│  │  │ Controller │ │ Controller │ │ Controller │       │       │
│  │  └─────┬──────┘ └─────┬──────┘ └─────┬──────┘       │       │
│  └────────┼───────────────┼──────────────┼──────────────┘       │
│           │               │               │                       │
│  ┌────────┼───────────────┼──────────────┼──────────────┐       │
│  │        │     SERVICES LAYER            │              │       │
│  │        │  ┌──────────┐ ┌──────────┐   │              │       │
│  │        │  │   User   │ │  Event   │   │              │       │
│  │        │  │ Service  │ │ Service  │   │              │       │
│  │        │  └────┬─────┘ └────┬─────┘   │              │       │
│  │        │       │             │         │              │       │
│  │        │  ┌────┴─────────────┴─────┐   │              │       │
│  │        │  │    EmailService        │   │              │       │
│  │        │  │   (PHPMailer/SMTP)     │   │              │       │
│  │        │  └────────────────────────┘   │              │       │
│  └────────┼───────────────────────────────┼──────────────┘       │
│           │                               │                       │
│  ┌────────┼───────────────────────────────┼──────────────┐       │
│  │        │      REPOSITORIES LAYER       │              │       │
│  │        │  ┌──────────┐ ┌──────────┐   │              │       │
│  │        │  │   User   │ │  Event   │   │              │       │
│  │        │  │Repository│ │Repository│   │              │       │
│  │        │  └────┬─────┘ └────┬─────┘   │              │       │
│  │        │       │             │         │              │       │
│  │        │  ┌────┴─────────────┴─────┐   │              │       │
│  │        │  │  Ticket, Payment,       │   │              │       │
│  │        │  │  Participant Repos      │   │              │       │
│  │        │  └────────────────────────┘   │              │       │
│  └────────┼───────────────────────────────┼──────────────┘       │
│           │                               │                       │
│  ┌────────┼───────────────────────────────┼──────────────┐       │
│  │        │        MIDDLEWARE             │              │       │
│  │        │  ┌─────────────────────────┐  │              │       │
│  │        │  │  Authentication         │  │              │       │
│  │        │  │  Authorization (Roles)  │  │              │       │
│  │        │  │  Session Management     │  │              │       │
│  │        │  └─────────────────────────┘  │              │       │
│  └────────┼───────────────────────────────┼──────────────┘       │
│           │                               │                       │
└───────────┼───────────────────────────────┼───────────────────────┘
            │                               │
┌───────────┼───────────────────────────────┼───────────────────────┐
│           │      DATA ACCESS LAYER        │                       │
│           │                               │                       │
│           │  ┌─────────────────────────┐  │                       │
│           │  │     PDO Connection      │  │                       │
│           │  │   (Prepared Statements) │  │                       │
│           │  └────────────┬────────────┘  │                       │
│           │               │                │                       │
└───────────┼───────────────┼────────────────┼───────────────────────┘
            │               │                │
┌───────────┼───────────────┼────────────────┼───────────────────────┐
│           │               │                │   DATABASE LAYER       │
│           │               │                │                        │
│           │  ┌────────────┴────────────────┴────────────┐          │
│           │  │         MySQL Database                    │          │
│           │  │  ┌──────────┐  ┌──────────┐             │          │
│           │  │  │  users   │  │  events  │             │          │
│           │  │  └──────────┘  └──────────┘             │          │
│           │  │  ┌──────────┐  ┌──────────┐             │          │
│           │  │  │ tickets  │  │ payments │             │          │
│           │  │  └──────────┘  └──────────┘             │          │
│           │  │  ┌──────────┐  ┌──────────┐             │          │
│           │  │  │participants│ │login_   │             │          │
│           │  │  │          │  │attempts  │             │          │
│           │  │  └──────────┘  └──────────┘             │          │
│           │  └──────────────────────────────────────────┘          │
│           │                                                        │
└───────────┼────────────────────────────────────────────────────────┘
            │
┌───────────┼────────────────────────────────────────────────────────┐
│           │           EXTERNAL SERVICES                             │
│           │                                                        │
│           │  ┌──────────────────────┐                              │
│           │  │   PayPal Sandbox     │  (Payment Processing)        │
│           │  │   API Integration    │                              │
│           │  └──────────────────────┘                              │
│           │                                                        │
│           │  ┌──────────────────────┐                              │
│           │  │   SMTP Server        │  (Email Sending)             │
│           │  │   (PHPMailer)        │                              │
│           │  └──────────────────────┘                              │
│           │                                                        │
└───────────┴────────────────────────────────────────────────────────┘
```

Projekti është ndërtuar mbi modelin **N-Tier Architecture** (Nëntë-Shtresor), i cili ndan aplikacionin në shtresa logjike të pavarura për të rritur sigurinë, mirëmbajtjen dhe skalueshmërinë.

### 1.2 Shtresa e Prezantimit (Presentation Layer)

Kjo shtresë menaxhon ndërveprimin me përdoruesin fundor. Është ndërtuar duke kombinuar teknologji moderne:

- **PHP (Server-Side Template)**: Faqet gjenerohen në server përpara se t'i dërgohen klientit, gjë që ndihmon në SEO dhe siguri. Përdoret një sistem view separation ku views ndodhen në `/frontend/views/`.

- **CSS3 & Custom Styling**: Përdoret një "Dark Event Mode" color palette moderne dhe profesionale për një dizajn responsiv që përshtatet në pajisje mobile dhe desktop. Struktura e CSS-ve është e organizuar sipas moduleve (`auth.css`, `dashboard.css`, `home.css`).

- **JavaScript (Client-Side)**: Përdoret për validime të formave përpara se të dërgohen në server, për integrimin e PayPal SDK, dhe për validime të avancuara si krahasimi i fjalëkalimeve dhe kontrolli i madhësisë së skedarëve.

- **PayPal JavaScript SDK**: Integrim i direkt për pagesat në shportë, duke siguruar që asnjë e dhënë bankare të mos kalojë apo të ruhet në serverin tonë (PCI Compliance).

### 1.3 Shtresa e Logjikës së Biznesit (Application Layer)

Këtu ndodhet "trupi" i aplikacionit. Logjika është e ndarë në module të qarta:

#### 1.3.1 Kontrollerat (Controllers)

Kontrollerat janë përgjegjës për menaxhimin e kërkesave HTTP dhe koordinimin e operacioneve:

- **AuthController**: Menaxhon autentikimin, regjistrimin, verifikimin e email-it, resetin e fjalëkalimit, dhe "Remember Me" funksionalitetin.

- **EventController**: Koordinon të gjitha operacionet që lidhen me eventet (listimi, detajet, regjistrimi, pagesat, lënia e eventeve). Funksionon për të dy rolet (user dhe admin) me logjika të kushtëzuara.

- **AdminController**: Menaxhon operacionet specifike të administratorit si menaxhimi i përdoruesve dhe ndryshimi i roleve.

- **UserController**: Menaxhon profilin e përdoruesit dhe përditësimet e të dhënave.

#### 1.3.2 Shërbimet (Services)

Shërbimet përmbajnë logjikën e biznesit dhe koordinimin midis repositorive:

- **UserService**: Menaxhon operacionet e përdoruesve si regjistrimi, hash-i i fjalëkalimeve, gjenerimi i kodit të verifikimit.

- **EventService**: Koordinon operacionet komplekse që prekin multiple tabela (eventet, pjesëmarrësit, biletat, pagesat) duke siguruar konsistencën e të dhënave.

- **EmailService**: Menaxhon dërgimin e email-ave duke përdorur PHPMailer me autentikim SMTP. Dërgon email-e verifikimi, reset kodi, dhe bileta.

#### 1.3.3 Repositoriet (Repositories)

Repositoriet abstraktojnë aksesin në bazën e të dhënave:

- **UserRepository**: Operacionet CRUD për tabelën `users`.
- **EventRepository**: Operacionet CRUD për tabelën `events`.
- **EventParticipantRepository**: Menaxhim i pjesëmarrësve të eventeve.
- **TicketRepository**: Menaxhim i biletave dhe statuseve të tyre.
- **PaymentRepository**: Regjistrim i pagesave.
- **PayPalLogRepository**: Audit trail për transaksionet PayPal.
- **LoginAttemptRepository**: Logging dhe menaxhim i tentativave të hyrjes.

#### 1.3.4 Middleware

Middleware ofron funksionalitete tërthore:

- **Authentication Middleware** (`require_auth()`): Siguron që përdoruesi është i autentifikuar para se të hyjë në faqe të mbrojtura.

- **Authorization Middleware** (`require_role()`, `require_any_role()`): Kontrollon rolet dhe lejohet aksesi bazuar në privilegjet.

- **Session Timeout**: Kontrollon 15 minuta pa aktivitet dhe bën logout automatik.

#### 1.3.5 Integrimi i API-ve

- **PayPal Sandbox Integration**: Komunikimi me PayPal API bëhet përmes PayPal JavaScript SDK në frontend dhe validime në backend. Çdo transaksion regjistrohet në `paypal_logs` për audit trail.

---

## 2. DATABAZA

### 2.1 Skema e Databazës

Databaza është zemra e sistemit dhe është projektuar sipas **formës së tretë normale (3NF)** për të minimizuar redundancën dhe për të ruajtur integritetin e të dhënave.

```
┌─────────────────────────────────────────────────────────────┐
│                      DATABASE SCHEMA                         │
│                                                              │
│  ┌──────────┐      ┌──────────┐      ┌──────────┐         │
│  │  users   │──────│ events   │──────│ tickets  │         │
│  │          │      │          │      │          │         │
│  │ • id     │◄───┐ │ • id     │◄───┐ │ • id     │         │
│  │ • email  │    │ │ • title  │    │ │ •event_id│         │
│  │ •password│    │ │ • date   │    │ │ •user_id │         │
│  │ • role   │    │ │ • price  │    │ │ • status │         │
│  └──────────┘    │ │ •created │    │ └──────────┘         │
│       │          │ │   _by    │    │       │               │
│       │          │ └──────────┘    │       │               │
│       │          │       │         │       │               │
│       │          │       │         │       │               │
│       │          │  ┌────┴─────────┴───────┘               │
│       │          │  │                                        │
│       │          │  ▼                                        │
│       │          │  ┌──────────────────┐                    │
│       │          │  │ event_participants│                    │
│       │          │  │                  │                    │
│       │          │  │ • id             │                    │
│       │          │  │ • event_id       │                    │
│       │          │  │ • user_id        │                    │
│       │          └──│ • status         │                    │
│       │             │ • joined_at      │                    │
│       │             │ • left_at        │                    │
│       │             └──────────────────┘                    │
│       │                                                      │
│       │                                                      │
│       │  ┌──────────────────────────────────────────┐       │
│       │  │         Related Tables                    │       │
│       │  │                                          │       │
│       │  │  ┌────────────┐  ┌────────────┐         │       │
│       │  │  │  payments  │  │paypal_logs │         │       │
│       │  └──│            │  │            │         │       │
│       │     │ • ticket_id│  │ • order_id │         │       │
│       │     │ • user_id  │  │ • user_id  │         │       │
│       │     │ • amount   │  │ • status   │         │       │
│       │     │ • provider │  │ • payload  │         │       │
│       │     └────────────┘  └────────────┘         │       │
│       │                                              │       │
│       │  ┌────────────┐  ┌────────────┐            │       │
│       └──│login_      │  │remember_   │            │       │
│          │attempts    │  │tokens      │            │       │
│          │            │  │            │       │       │
│          │ • email      │  │ • user_id  │            │       │
│          │ • success │  │ • token    │            │       │
│          │ • ip_addr │  │ • expires  │            │       │
│          └────────────┘  └────────────┘            │       │
│                                                      │       │
└──────────────────────────────────────────────────────┘
```

### 2.2 Struktura e Tabelave Kryesore

#### 2.2.1 Users & Autentikimi

- **users**: Tabela kryesore që mban të dhënat e përdoruesve (email, fjalëkalim i hash-uar, rol, emër, foto profili, status verifikimi).

- **login_attempts**: Një "black box" që regjistron çdo tentativë hyrjeje (IP, koha, pajisja, sukses/dështim). Përdoret për detektimin e brute-force attacks dhe account lockout.

- **remember_tokens**: Tokena të hash-uar për "Remember Me" funksionalitetin me data skadimi.

- **password_resets**: Kode verifikimi për reset të fjalëkalimit me kohë skadimi.

#### 2.2.2 Menaxhimi i Eventeve

- **events**: Tabela kryesore që mban metadatat e eventeve (titull, kategori, datë, kohë, lokacion, numri total dhe i disponueshëm i biletave, çmimi, status pagese). Lidhet me `users` përmes `created_by`.

- **event_participants**: Regjistron pjesëmarrjen e përdoruesve në evente. Statusi mund të jetë 'joined' ose 'left', me data përkatëse.

- **tickets**: Regjistron biletat që janë krijuar për çdo regjistrim. Statusi mund të jetë 'paid', 'cancelled', etj.

- **payments**: Regjistron të gjitha pagesat (PayPal, manual, etj.) me detaje si provider, ID transaksioni, shuma, status.

- **paypal_logs**: Audit trail i plotë për çdo transaksion PayPal (order_id, payload, IP, user agent) për qëllime sigurie dhe debugging.

### 2.3 Integriteti Referencial

Përdoren **Foreign Keys** për të parandaluar të dhënat "jetime" dhe për të garantuar konsistencën:

- `events.created_by` → `users.id` (ON DELETE RESTRICT)
- `event_participants.user_id` → `users.id` (ON DELETE CASCADE)
- `event_participants.event_id` → `events.id` (ON DELETE CASCADE)
- `tickets.user_id` → `users.id` (ON DELETE CASCADE)
- `tickets.event_id` → `events.id` (ON DELETE CASCADE)
- `payments.user_id` → `users.id` (ON DELETE CASCADE)
- `paypal_logs.user_id` → `users.id` (ON DELETE CASCADE)
- `paypal_logs.event_id` → `events.id` (ON DELETE CASCADE)

---

## 3. FUNKSIONALITETET DHE LOGJIKA TEKNIKE

### 3.1 Sistemi i Autentikimit

Autentikimi ndjek një rrjedhë të sigurt dhe të verifikuar:

1. **Marrja e Kredencialëve**: Email dhe fjalëkalim merren nga forma dhe pastrohen (trim).

2. **Account Lockout Check**: Kontrollohet nëse përdoruesi ka 7+ tentativa të dështuara në 30 minuta të fundit. Nëse po, aksesi bllokohet për 30 minuta.

3. **Prepared Statements**: Përdorimi i Prepared Statements me PDO për të gjetur përdoruesin (Mbrojtje nga SQL Injection).

4. **Verifikimi i Hash-it**: Përdorimi i `password_verify()` për krahasimin e fjalëkalimit me hash-in e ruajtur (bcrypt algorithm).

5. **Verifikimi i Email-it**: Kontrollohet nëse përdoruesi ka verifikuar email-in e tij përpara se të lejohet hyrja.

6. **Session Management**: Nëse suksesshëm, krijohet një sesion i sigurt me `user_id`, `role`, `email`, dhe `last_activity` timestamp. Session ID mund të rigjenerohet për të parandaluar Session Hijacking.

7. **Login Attempt Logging**: Çdo tentativë (suksesshëm ose dështues) regjistrohet në `login_attempts` për audit trail.

8. **Remember Me**: Nëse zgjedhur, krijohet një token i hash-uar që ruhet në cookie dhe në databazë me datë skadimi 30 ditë.

### 3.2 Procesi i Regjistrimit në Evente dhe Pagesave

Ky është funksionaliteti më kompleks i sistemit:

#### 3.2.1 Evente Falas (Free Events)

1. **Validimi**: Kontrollohet nëse eventi ekziston, ka bileta të disponueshme, dhe përdoruesi nuk është regjistruar tashmë.

2. **Rezervimi i Biletës**: `available_tickets` zvogëlohet me 1 duke përdorur atomic operation.

3. **Krijimi i Pjesëmarrësit**: Regjistrohet në `event_participants` me status 'joined'.

4. **Krijimi i Biletës**: Krijohet një biletë në `tickets` me status 'paid' dhe çmim 0.

5. **Dërgimi i Email-it**: Bileta dërgohet automatikisht në email të përdoruesit përmes PHPMailer.

#### 3.2.2 Evente të Paguara (Paid Events)

1. **Validimi i Inventarit**: Përpara kalimit te PayPal, sistemi kontrollon nëse ka bileta në dispozicion.

2. **Rezervimi**: `available_tickets` zvogëlohet me 1 (atomic operation).

3. **PayPal Session**: Në frontend, PayPal JavaScript SDK krijon një CheckoutSession.

4. **Completion Handler**: Pas pagesës së suksesshme, `completePaypalPayment()` thirret me `order_id`.

5. **PayPal Logging**: Transaksioni regjistrohet në `paypal_logs` me të gjitha detajet (order_id, payload, IP, user agent).

6. **Finalizimi**: Krijohen `event_participant`, `ticket` (me status 'paid'), dhe `payment` record.

7. **Email Notification**: Bileta dërgohet në email me detajet e eventit.

### 3.3 Funksionaliteti "Leave Event"

Përdoruesi mund të lërë një event për të cilin është regjistruar:

1. **Validimi**: Kontrollohet nëse përdoruesi është aktualisht i regjistruar (status 'joined').

2. **Përditësimi i Pjesëmarrësit**: Statusi ndryshohet në 'left' dhe regjistrohet `left_at` timestamp.

3. **Anulimi i Biletës**: Statusi i biletës ndryshohet në 'cancelled'.

4. **Lirimi i Biletës**: `available_tickets` rritet me 1, duke e bërë bileta të disponueshme për përdorues të tjerë.

5. **Re-regjistrimi**: Përdoruesi mund të regjistrohet përsëri në të njëjtin event (pasi statusi i biletës së vjetër është 'cancelled').

### 3.4 Sistemi i Email-ave (PHPMailer)

Ndryshe nga funksioni i thjeshtë `mail()` i PHP, projekti përdor **PHPMailer** me autentikim SMTP:

- **SMTP Authentication**: Autentikimi me kredenciale në konfigurimin e serverit SMTP.

- **Email Templates**: Email-e të strukturuara me HTML për verifikim, reset fjalëkalimi, dhe bileta.

- **Error Handling**: Regjistrimi i gabimeve për debugging dhe përmirësim.

- **Security**: SSL/TLS encryption për komunikimin me serverin SMTP.

---

## 4. SIGURIA E IMPLEMENTUAR

Projekti implementon mjete të shumta sigurie për të mbrojtur përdoruesit dhe të dhënat:

### 4.1 XSS Protection (Cross-Site Scripting)

- **htmlspecialchars()**: Çdo output që shfaqet në ekran kalon nëpër `htmlspecialchars()` për të konvertuar karakteret e rrezikshme në entitete HTML të sigurta.

- **Shembull**: 
  ```php
  echo htmlspecialchars($user->name);  // Parandalon <script> injections
  ```

### 4.2 SQL Injection Protection

- **Prepared Statements**: Të gjitha kërkesat SQL përdorin Prepared Statements me PDO, duke parandaluar SQL Injection.

- **Parameter Binding**: Të gjitha vlerat lidhen si parametra, jo si string concatenation.

- **PDO Emulation Off**: `PDO::ATTR_EMULATE_PREPARES => false` siguron që prepared statements ekzekutohen në nivel të serverit MySQL.

### 4.3 Brute-Force Mitigation

- **Login Attempts Tracking**: Tabela `login_attempts` regjistron çdo tentativë hyrjeje (suksesshëm ose dështues).

- **Account Lockout**: Pas 7 tentativave të dështuara në 30 minuta, llogaria bllokohet automatikisht për 30 minuta.

- **Counter Reset**: Në hyrje të suksesshme, counter-i i tentativave të dështuara rivendoset në 0.

### 4.4 Session Security

- **Session Timeout**: Pas 15 minuta pa aktivitet, sesioni shkatërrohet automatikisht dhe përdoruesi ridrejtohet në login.

- **Session Regeneration**: Session ID mund të rigjenerohet pas autentikimit të suksesshëm për të parandaluar Session Fixation.

- **Secure Cookies**: "Remember Me" tokens ruhen në cookies të sigurta (httponly flag).

### 4.5 Data Sanitization

- **Input Validation**: Përdorimi i `filter_var()` për email-et dhe validim të formateve të tjera.

- **Type Casting**: Të gjitha inputet numerike kastojnë në tipet e duhura (int, float).

- **Maxlength Attributes**: HTML5 `maxlength` attributes në forma për të kufizuar inputet.

- **File Upload Validation**: Validim i tipit dhe madhësisë së skedarëve të ngarkuar (profile images).

### 4.6 Password Security

- **bcrypt Hashing**: Fjalëkalimet hash-ohen duke përdorur `password_hash()` me bcrypt algorithm (cost factor 10).

- **Verification**: `password_verify()` përdoret për krahasim në vend të string comparison.

- **Minimum Length**: Fjalëkalimet duhet të jenë të paktën 6 karaktere.

### 4.7 Role-Based Access Control (RBAC)

- **Middleware Protection**: `require_role()` dhe `require_any_role()` sigurojnë që vetëm përdoruesit me role të përshtatshme aksesojnë faqe specifike.

- **Dynamic Redirects**: Redirects dinamike bazuar në strukturën e URL-ve (/admin/ vs root) për ta bërë më të sigurt.

### 4.8 Audit Trail

- **Login Logging**: Të gjitha tentativat e hyrjes regjistrohen me IP, user agent, dhe timestamp.

- **PayPal Transaction Logging**: Çdo transaksion PayPal regjistrohet me të gjitha detajet për audit dhe debugging.

- **Payment Logging**: Të gjitha pagesat regjistrohen në tabelën `payments` për histori dhe raportim.

---

## 5. STRUKTURA E SKEDARËVE

Një pasqyrim i organizimit të kodit:

```
eventhub/
│
├── public/                    # Entry Points (Public URLs)
│   ├── index.php             # Homepage
│   ├── login.php             # Login entry point
│   ├── register.php          # Registration entry point
│   ├── profile.php           # User profile entry point
│   ├── events.php            # Events listing entry point
│   ├── event_details.php     # Event details entry point
│   ├── event_join.php        # Join event handler
│   ├── event_leave.php       # Leave event handler
│   ├── event_payment.php     # Payment processing entry point
│   └── admin/                # Admin entry points
│       ├── users.php
│       ├── events.php
│       └── ...
│
├── frontend/                 # Presentation Layer (Views)
│   └── views/
│       ├── home/             # Homepage views
│       ├── auth/             # Authentication views
│       │   ├── login.php
│       │   ├── register.php
│       │   ├── verify.php
│       │   ├── forgot_password.php
│       │   └── reset_password.php
│       ├── admin/            # Admin dashboard views
│       │   ├── users.php
│       │   ├── events.php
│       │   ├── event_form.php
│       │   └── event_details.php
│       ├── events/           # Event-related views
│       │   ├── details.php
│       │   ├── payment.php
│       │   └── registered.php
│       └── profile/          # User profile views
│           └── profile.php
│
├── backend/                  # Business Logic Layer
│   ├── controllers/          # Request Handlers
│   │   ├── AuthController.php
│   │   ├── EventController.php
│   │   ├── AdminController.php
│   │   └── UserController.php
│   │
│   ├── services/             # Business Logic Services
│   │   ├── UserService.php
│   │   ├── EventService.php
│   │   └── EmailService.php
│   │
│   ├── repositories/         # Data Access Layer
│   │   ├── UserRepository.php
│   │   ├── EventRepository.php
│   │   ├── EventParticipantRepository.php
│   │   ├── TicketRepository.php
│   │   ├── PaymentRepository.php
│   │   ├── PayPalLogRepository.php
│   │   └── LoginAttemptRepository.php
│   │
│   ├── models/               # Data Models
│   │   ├── User.php
│   │   ├── Event.php
│   │   ├── EventParticipant.php
│   │   ├── Ticket.php
│   │   └── Payment.php
│   │
│   ├── middleware/           # Cross-cutting Concerns
│   │   └── auth.php          # Authentication & Authorization
│   │
│   └── config/               # Configuration Files
│       ├── database.php      # Database connection
│       ├── email.php         # Email server config
│       └── paypal.php        # PayPal API credentials
│
├── assets/                   # Static Assets
│   ├── css/                  # Stylesheets
│   │   ├── auth.css          # Authentication pages styling
│   │   ├── dashboard.css     # Dashboard styling (admin + user)
│   │   └── home.css          # Homepage styling
│   ├── js/                   # JavaScript files
│   └── images/               # Image assets
│
├── uploads/                  # User Uploads
│   └── profiles/             # Profile images
│
└── vendor/                   # Third-party Dependencies (Composer)
    └── phpmailer/            # PHPMailer library
```

### 5.1 Shpjegimi i Strukturës

- **`/public/`**: Këto janë entry points që mund të aksesohen direkt nga browser. Çdo skedar përfshin middleware dhe thirr kontrollerat e duhura.

- **`/frontend/views/`**: Views janë template-et PHP që renderon HTML për përdoruesin. Ato janë të ndara sipas modulit për organizim të mirë.

- **`/backend/controllers/`**: Kontrollerat marrin kërkesat HTTP, validojnë inputin, dhe koordinojnë operacionet.

- **`/backend/services/`**: Shërbimet përmbajnë logjikën e biznesit dhe koordinimin midis repositorive.

- **`/backend/repositories/`**: Repositoriet abstraktojnë aksesin në bazën e të dhënave duke përdorur Prepared Statements.

- **`/backend/models/`**: Modelet përfaqësojnë strukturën e të dhënave dhe objektet e biznesit.

- **`/backend/middleware/`**: Middleware siguron autentikimin dhe autorizimin para se të ekzekutohet kodi kryesor.

- **`/backend/config/`**: Skedarët e konfigurimit përmbajnë kredenciale dhe parametra konfigurimi (nuk duhet të commit-ohen në version control në mënyrë të sigurt).

---

## 6. TEKNOLOGJITË E PËRDORURA

### 6.1 Backend

- **PHP 7.4+**: Gjuha kryesore e programimit (Server-side)
- **MySQL**: Sistemi i menaxhimit të bazës së të dhënave
- **PDO**: PHP Data Objects për abstraksionin e bazës së të dhënave
- **PHPMailer**: Bibliotekë për dërgimin e email-ave me SMTP

### 6.2 Frontend

- **HTML5**: Markup language për strukturën e faqeve
- **CSS3**: Styling dhe design (Custom Dark Theme)
- **JavaScript (Vanilla)**: Client-side validations dhe PayPal SDK integration

### 6.3 External Services

- **PayPal Sandbox API**: Për pagesa në mënyrë testimi
- **SMTP Server**: Për dërgimin e email-ave

### 6.4 Development Tools

- **Composer**: Dependency management për PHP
- **XAMPP**: Local development environment

---

## 7. FLUXI I TË DHËNAVE (DATA FLOW)

### 7.1 Shembull: Regjistrimi i Një Përdoruesi të Ri

```
1. Browser → public/register.php
2. public/register.php → AuthController::register()
3. AuthController → UserService::register()
4. UserService → UserRepository::create()
5. UserRepository → MySQL Database (INSERT)
6. UserService → EmailService::sendVerificationEmail()
7. EmailService → SMTP Server (PHPMailer)
8. Response → Browser (Success message + redirect to verify.php)
```

### 7.2 Shembull: Regjistrimi në një Event të Paguar

```
1. Browser → public/event_payment.php
2. public/event_payment.php → EventController::showPaymentForm()
3. EventController → EventService::getById()
4. EventService → EventRepository::findById()
5. EventRepository → MySQL Database (SELECT)
6. Response → Browser (Payment form with PayPal SDK)
7. User completes PayPal payment → PayPal JavaScript SDK
8. PayPal SDK → PayPal Sandbox API
9. PayPal response → Browser → fetch('event_payment.php')
10. Browser → public/event_payment.php (POST with orderID)
11. public/event_payment.php → EventController::completePaypalPayment()
12. EventController → PayPalLogRepository::logTransaction()
13. EventController → EventService::finalizePaidRegistration()
14. EventService → Multiple Repositories:
    - EventParticipantRepository::create()
    - TicketRepository::create()
    - PaymentRepository::create()
15. All Repositories → MySQL Database (INSERT transactions)
16. EventController → EmailService::sendTicketEmail()
17. EmailService → SMTP Server
18. Response → Browser (Success + redirect to event_details.php)
```

---

Ky dokumentacion ofron një pasqyrë të plotë të arkitekturës, sigurisë, dhe funksionaliteteve të platformës EventHub. Struktura e projektuar siguron skalueshmëri, mirëmbajtje të lehtë, dhe siguri të lartë për përdoruesit fundorë.
