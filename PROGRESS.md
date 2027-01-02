# amitkyadav.com — योजना और प्रगति

**स्थिति • Phase 4B.1 का लोकल परीक्षण पूरा।** आठ Astro आइटम, मीडिया और Gutenberg revision restore सत्यापित।

**अगला काम** — Phase 4B.2 के भाषा और प्रकाशन नियम।

## स्वीकृत योजना

| चरण | प्राथमिकता | काम और पूरा होने की कसौटी |
|---|---|---|
| 0 • पूरा | P0 | Gutenberg स्वीकृत। फ़ोन के keyboard और gallery upload की regression जाँच Phase 2 में करें। |
| 1 • पूरा | P0 | Staging SQL के 19 tables restore किए। स्थानीय WordPress में आठ लेख import हुए और Gutenberg के 46 blocks validate हुए। |
| 2 • staging परीक्षण पूरा | P0 | आसान login, mobile editor, autosave/recovery, images, captions, gallery, video links, हिंदी और manual publishing |
| 3 • पूरा | P0 | निजी previews, revision restore, schedule बदलना व रद्द करना, due publication, rollback और isolated missed-event recovery सत्यापित। |
| 4A • समीक्षा | P0 | पहले sample content से local responsive HTML prototype दिखाएँ। मोबाइल और desktop पर homepage, swipe carousel, Technology, कविता, Stories, Life, About, footer और article preview देखें। Feedback के बाद अमित की स्वीकृति लें। |
| 4B • बाकी | P0 | स्वीकृत UI को theme में लागू करें, staging पर prototype से मिलाएँ और review लें। |
| 5 • बाकी | P0 | SEO, redirects, search, RSS, accessibility, performance, automated tests, backup और rollback rehearsal |
| 6 • बाकी | P1 | Telegram bot से Publish Now, Review, Schedule, Regenerate और Reject। असफल या दोहरे अनुरोध का परीक्षण |
| 7 • बाकी | P1 | अनुसंधान, स्रोत, duplicate जाँच, लेख का draft और Telegram notification |
| 8 • बाकी | P2 | Readership के आधार पर सुझाया गया समय। समय के साथ reach मापें। |
| 9 • बाकी | P2 | Email newsletter और आगे का विस्तार |

## प्रस्तावित architecture

**प्राथमिक विकल्प** — मौजूदा hosting पर self-hosted WordPress, Gutenberg, custom theme और अलग publishing plugin। WordPress के native posts, revisions, media और scheduling का उपयोग करें। Gutenberg का मोबाइल अनुभव और hosting सफल रहने पर ही Astro frontend बदलें। Astro + headless WordPress से मौजूदा templates बच सकते हैं, लेकिन preview और public build को sync करना पड़ेगा। Editor असफल हो तो custom mobile editor का परीक्षण करें। Budget मौजूदा hosting के ऊपर ₹0 है।

### एक ही publishing system के दो रास्ते

```mermaid
flowchart TD
  A["Mobile CMS"] --> B["Autosaved draft + media"]
  B --> C["Private preview"]
  C -->|Edit| B
  C -->|Publish| P["Publishing plugin + WordPress core"]
  C -->|Schedule| S["Approved revision + UTC time"]
  F["Official feeds"] --> G["Research, deduplicate, generate, verify"]
  G --> H["CMS draft with sources"]
  H --> T["Telegram approval"]
  T -->|Publish Now| P
  T -->|Review in CMS| C
  T -->|Schedule| S
  T -->|Regenerate| G
  T -->|Reject| X["Archive"]
  S -->|Server cron| P
  P --> D[("Production DB + media")]
  D --> W["Theme, homepage, search, RSS"]
  W --> L["Check live URL and confirm"]
```

- **Manual पहले।** मोबाइल से content type चुनें, text, फोटो, link, audio या video जोड़ें। असली layout देखें और publish करें। रोज़ की publishing में GitHub या staging खोलने की जरूरत नहीं होगी।
- **Automation।** हर दिन अधिकतम एक मुख्य AI draft। पर्याप्त विश्वसनीय खबर न हो तो skip करें। Source URLs, तारीख़ और दावों का मिलान रखें। AI को केवल draft बनाने की अनुमति दें। अंतिम मंजूरी अमित देंगे। Publish Now स्वयं उस revision की मंजूरी है।
- **Telegram।** सारांश, cover, sources और पाँच actions दिखाएँ। Review उसी draft के authenticated preview पर खुले। Schedule में preset और custom date/time रखें। Asia/Kolkata दिखाएँ और UTC में समय रखें। सुबह 7 बजे उदाहरण है। असली recommendation analytics मिलने के बाद आएगी।
- **विश्वसनीयता।** Webhook secret और authorized Telegram user ID जाँचें। एक ही revision पर दो taps या retry से एक ही publish हो। Edit या regenerate होने पर पुरानी मंजूरी और schedule अमान्य हों। विफलता पर retry और सूचना दें। Live URL जाँचकर ही सफलता बताएँ। Bot या AI बंद होने पर भी manual flow काम करे।
- **अलग जिम्मेदारियाँ।** Theme में presentation, plugin में publishing/API, automation में sources और model providers। PHP + MySQL/MariaDB, custom CSS/Tailwind, Python या Node.js, Telegram Bot API, Playwright और PHPUnit प्रस्तावित हैं। Ollama के लिए चालू मशीन चाहिए। Hosted inference free quota तक सीमित रखें। Secrets server पर रखें।

### Code release और content की सुरक्षा

```mermaid
flowchart LR
  A[Local] --> B[GitHub branch + PR]
  B --> C[Automated checks]
  C --> D[Staging with separate DB]
  D --> E[Owner review]
  E --> F[Deploy approved code]
  F --> G[Smoke test or rollback]
```

नए setup में GitHub पर code, automation और documentation रहें। लेख और revisions production DB में, uploads media storage में रहें। दोनों का अलग backup और restore test हो। Staging database, test posts या uploads को production पर कॉपी न करें। हर release में tested commit और rollback version दर्ज करें।

### Content और design

- मुख्य navigation में Technology (AI Updates, Tools, QA और Tutorials), Poetry, Stories, Life और About। Footer में Contact, social links, RSS और Archive। नाम बदलने पर पुराने URLs सुरक्षित रखें।
- Homepage पर latest AI lead, manual pin, फोटो और summary वाला swipe carousel, Personal और Poetry previews, QA, छोटा परिचय। CMS से navigation, featured posts, sections, About, social links और publishing settings बदल सकें।
- Technology की default भाषा English और Poetry की हिंदी। Life/Stories में लेखक चुनें। हिंदी और English के editable versions अलग URLs से जुड़े हों। Roman Hindi का अलग विकल्प रहे। नई पोस्ट के उदाहरण `/technology/article-name/` और `/hi/technology/article-name/` हैं।
- Life में अपना Instagram caption, फोटो, मूल video link और पूरा लेख। Poetry में stanza spacing और recitation, Stories में chapters, Technology में code और sources सुरक्षित रहें।

## Phase 0 — जाँच और निर्णय

| जाँच | परिणाम और शेष काम |
|---|---|
| वर्तमान deployment | GitHub workflows में Node 22 और FTPS मिले। Production `/public_html/` में और staging `/public_html/staging/` में है। Production workflow staging को exclude करता है। दोनों paths nested हैं। प्रयोग के लिए अलग document root और database की पुष्टि करें। |
| Hosting | WordPress 7.2 staging के अलग editorlab folder में स्थापित है। MariaDB 12.3.4, PHP 8.2.37, HTTPS, REST, loopback और WordPress.org connectivity सत्यापित हैं। PHP upgrade का scope और rollback Phase 1 में जाँचें। |
| Gutenberg | [कविता](https://staging.amitkyadav.com/editorlab/wp-admin/post.php?post=5&action=edit) और [चित्र वाला लेख](https://staging.amitkyadav.com/editorlab/wp-admin/post.php?post=8&action=edit) draft में हैं। Block markup डालकर visual editor में जाँचा। Save, reopen, authenticated theme preview, हिंदी, line breaks, caption और link सफल। Image मौजूदा staging URL से ली। |
| वैकल्पिक editor | [Quill demo](https://quilljs.com/) में 390 px emulation पर हिंदी की दो पंक्तियाँ दर्ज हुईं। पूरे demo editor की scroll width 346 और client width 299 px थी। अपने sample पर layout फिर जाँचें। Quill custom editor की library है, पूरा CMS बनाने का काम अलग होगा। |
| फ़ोन पर acceptance | Gutenberg स्वीकृत है। असली फ़ोन से keyboard, gallery upload, autosave और preview की regression जाँच Phase 2 में करें। |

## मौजूदा व्यवस्था

- Production का `/admin/` Sveltia CMS से `master` पर लिखता है। GitHub Actions, Astro और Pagefind का build बनाकर Hostinger पर FTPS से भेजता है।
- Staging का `/admin/` अलग `staging` branch पर लिखता है। Production में सेव किए draft का preview स्वतः staging पर नहीं बनता। Keystatic स्थानीय fallback है।
- मौजूदा Devanagari/Roman switch लिप्यंतरण करता है। अर्थ के हिंदी/English अनुवाद के लिए अलग content चाहिए।
- बजट अतिरिक्त ₹0 है। नई paid CMS subscription या paid AI API योजना का हिस्सा नहीं है।

## हर commit और लैपटॉप बदलते समय

हर project-change commit में इसी फ़ाइल के अंत में एक प्रविष्टि जोड़ें। तारीख, branch और commit का subject लिखें, फिर क्या बदला, कैसे जाँचा और अगला काम दर्ज करें। चरण पूरा हो तो ऊपर उसकी स्थिति और “अगला काम” भी अपडेट करें। अधूरे या बिना जाँचे काम को उसी रूप में लिखें।

लैपटॉप बदलने से पहले branch को GitHub पर push करें। अगले लैपटॉप पर उसी branch का नवीनतम commit खोलें। सिर्फ़ local commit या chat में दर्ज प्रगति दूसरे लैपटॉप के checkout में नहीं आएगी।

## प्रगति — पुरानी से नई

### 2027-01-01 · `docs/website-progress` · `docs: add website plan and progress log`

- **किया:** Repository की समीक्षा, तय प्राथमिकताएँ और आगे के छह चरण एक जगह दर्ज किए। CMS परीक्षण और implementation बाकी हैं।
- **जाँच:** दोनों live domains के homepage, admin और CMS config पढ़े गए। Production config ने `master` और staging ने `staging` लौटाया। समीक्षा के समय staging 11 commits पीछे थी। Editor में sign-in, upload या publish का परीक्षण बाकी है।
- **अगला:** मोबाइल editor का परीक्षण। पहली जाँच यह होगी कि हिंदी कविता की पंक्तियाँ और फोटो वाली पोस्ट के पैराग्राफ सेव करने के बाद सही बने रहते हैं।

### 2027-01-01 · `docs/website-progress` · `docs: record approved publishing architecture and start phase 0`

- **किया** — 12 स्वीकृत निर्णय, दो publishing flows, अलग code release, Phase 0–9 और migration की कसौटियाँ दर्ज कीं। ऊपर का नया roadmap शुरुआती छह चरणों की जगह लागू है।
- **जाँच** — दोनों deploy workflows देखे और isolated browser demos पर शुरुआती परीक्षण किया। परिणाम Phase 0 तालिका में हैं।
- **अगला** — hPanel के plan और resources की पुष्टि, वास्तविक मोबाइल पर editor परीक्षण और तकनीक का अंतिम चयन।

### 2027-01-01 · `docs/website-progress` · `docs: record hPanel review and UI prototype approval step`

- **किया** — Phase 0 की hosting जाँच आगे बढ़ाई और Phase 4 में implementation से पहले local HTML preview व स्वीकृति जोड़ी।
- **जाँच** — hPanel में settings पढ़ीं। नई installation, database creation, cron execution और deployment बाकी हैं। खाते की विस्तृत जानकारी repository से बाहर रखी गई है।
- **अगला** — अलग test resources सत्यापित करें और फ़ोन पर कविता तथा फोटो वाले लेख की save, reopen और preview जाँच पूरी करें।

### 2027-01-01 · `docs/website-progress` · `docs: record staging runtime checks and editor test scope`

- **जाँच** — staging workflow की FTPS destination और hPanel site selector का मिलान किया। PHP में MySQLi, PDO MySQL, GD, Imagick, OpenSSL, cURL और ZIP उपलब्ध हैं। MySQL client से server version तय नहीं होता।
- **निर्णय** — Auto Installer staging dashboard पर भी parent domain चुनता है। Wizard में स्पष्ट रूप से `staging.amitkyadav.com/editor-lab` और नया database चुना। PHP version का default बदलाव साझा configuration को प्रभावित कर सकता है। मौजूदा PHP और staging scope सत्यापित होने पर ही आगे बढ़ें।
- **शेष** — Installation की पुष्टि, वास्तविक database और editor परीक्षण, scheduled jobs और outbound access की जाँच। अभी production या अन्य domain पर deployment अधिकृत नहीं है।

### 2027-01-01 · `docs/website-progress` · `docs: verify isolated staging WordPress install and Astro routes`

- **किया** — Hostinger ने hyphen अस्वीकार किया। अंतिम path `staging.amitkyadav.com/editorlab/` है। WordPress को अलग subdirectory में नए database विकल्प और मौजूदा PHP 8.2 पर install किया।
- **जाँच** — installation से पहले इस पते पर 404 था। बाद में WordPress home, login और REST index तीनों पर HTTP 200 मिला। staging का Astro homepage और पुराना CMS config भी HTTP 200 दे रहे हैं। Config में branch `staging` है।
- **शेष** — server version, Site Health, authenticated editor और असली फ़ोन पर usability जाँचें। केवल installation से CMS का अंतिम चयन तय नहीं होता।

### 2027-01-01 · `docs/website-progress` · `docs: verify WordPress health and Hindi draft round trip`

- **जाँच** — Site Health में MariaDB 12.3.4, MySQLi, REST, HTTPS, loopback, HTTP requests और WordPress.org connectivity की पुष्टि हुई। एक scheduled event देर से था। धीमी प्रतिक्रिया और page cache की अनुपस्थिति एक critical finding है।
- **बदलाव** — staging editorlab पर search indexing बंद की। HTML में noindex और nofollow मिले। यह access control नहीं है।
- **Editor** — Gutenberg में दो अंतरों का हिंदी draft सहेजा। दोबारा खोलने और authenticated theme preview में चारों पंक्तियाँ मिलीं। दूसरे draft में staging image URL, caption और link सहेजे। दोनों unpublished हैं।

### 2027-01-01 · `docs/website-progress` · `docs: record phase 0 preview, privacy and scheduler results`

- **Editor** — दोनों drafts दोबारा खोले और theme previews मिलाए। Mobile canvas में caption व link सहित चित्र 521 × 274 पर दिखा। दोनों लेख unpublished हैं।
- **Visibility** — anonymous preview पर दोनों के लिए 404 और REST पर 401 मिला। Homepage, feed और REST search में test content नहीं मिला। Staging पर noindex जानबूझकर सक्रिय है।
- **Site Health** — दोबारा जाँच में scheduled events चल रहे थे। 23 checks पास हुए। Server response median 321 ms था और पहली critical warning हट गई। Inactive themes, पुराना PHP, noindex और page cache की चार recommendations रहीं। वास्तविक समय पर scheduled publish की जाँच Phase 3 में करें।
- **निर्णय** — Gutenberg मौजूदा hosting पर काम करता है। Quill demo में हिंदी input चला था, लेकिन custom implementation में storage, media और revisions जोड़ने पड़ेंगे। फ़ोन परीक्षण स्वीकार होने पर WordPress के native features को आधार बनाएँ। Production migration के लिए अलग अनुमति चाहिए।

### 2027-01-01 · `docs/website-progress` · `docs: accept Gutenberg and start staging migration audit`

- **निर्णय** — Gutenberg स्वीकृत। स्वीकृति को वास्तविक फ़ोन पर सभी checks का प्रमाण नहीं माना गया है।
- **दायरा** — Phase 1 में staging का मौजूदा Astro content और WordPress editorlab अलग-अलग जाँचें। Backup और restore artifacts को public repository से बाहर रखें।

### 2027-01-01 · `docs/website-progress` · `docs: record staging backup, route inventory and restore checks`

- **Snapshot** — staging commit `61f64bc748acdd860b1c994ea97b6546e233d901`। निजी archive `staging-backup-2027-01-01.zip` में source ZIP, WordPress WXR, inventory.json, rendered HTML, RSS, media और SHA256SUMS.txt हैं। Archive SHA-256 `AF182D8896E06EFEE8218EA6F4AC3A9D70E9F8622EC6C9E8D2E7501D0F11D77A`। दूसरे लैपटॉप पर restore के लिए निजी archive भी चाहिए।
- **Restore** — अलग स्थानीय फ़ोल्डर में ZIP खोलकर 19 checksums और 79 source files को Git blobs से मिलाया। सभी सफल। यह file-level recovery है।
- **Content** — आठों staging URL पर HTTP 200। हर लेख का title, canonical URL, भाषा, तारीख़ और draft/RSS membership जाँचे। 2 published और 6 draft। RSS में दोनों published कविताएँ मिलीं। सभी तीन chapters के series links, चार WebP variants, WAV और video embed reference जाँचे।
- **WordPress** — WXR के 6 records में दो test post drafts हैं। कविता के line breaks और AI लेख के caption, source link व image reference जाँचे। WXR में attachment records नहीं मिले। यह database, credentials या installed plugins का पूरा backup नहीं है।
- **सीमा** — snapshot केवल staging का है। इसे production content inventory की जगह उपयोग न करें। WordPress import, database restore और MDX से Gutenberg conversion की वास्तविक जाँच बाकी है।

| मौजूदा staging path | स्थिति | migration में जाँच |
|---|---|---|
| `/poet/jo-soya-nahi/` और `/poet/rat-aur-tum/` | प्रकाशित | हिंदी, तारीख़ और RSS |
| `/poet/chand-tare-todakar/` | ड्राफ्ट | स्थायी Roman slug |
| `/poet/recitation-check/` | ड्राफ्ट | WAV और audio player |
| `/engineer/component-reference/` | ड्राफ्ट | Callout, code, Figure, Gallery और Video |
| `/story/fixture-series-part-1/`, `-2/`, `-3/` | ड्राफ्ट | तीनों chapters का क्रम और `/series/story/fixture-series/` |

### 2027-01-01 · `docs/website-progress` · `docs: capture the staging database backup scope`

- **Backup** — editorlab के Site Health में मिले database identifier का hPanel और phpMyAdmin में मिलान किया। उसी database का SQL export लिया। 19 CREATE TABLE statements, सही prefix, staging site URL और COMMIT मिले।
- **गोपनीयता** — SQL और credentials GitHub में नहीं रखे गए। Restore के नतीजे अलग दर्ज होंगे।

### 2027-01-01 · `docs/website-progress` · `docs: verify staging SQL recovery and table checksums`

- **SQL restore सफल** — 19 tables, 270 rows। MariaDB 12.3.4 staging export को स्थानीय MariaDB 12.3.2 में import किया। सभी CHECK TABLE सफल रहे। उसी copy को पुनः dump और import किया। 19/19 tables के row counts और extended checksums दोनों copies में समान मिले। Site URL भी editorlab से मिला।
- **सीमा** — यह दो स्थानीय restores की तुलना है। चालू server के बदलते rows से snapshot के बाद तुलना नहीं की गई। Backup निजी है।

### 2027-01-02 · `docs/website-progress` · `docs: record staging migration rehearsal and Gutenberg validation`

- **परिवेश** — WordPress 7.2, PHP 8.2.37 और MariaDB 12.3.2 की अलग local copy में staging SQL restore किया। External HTTP और cron को test में बंद रखा। अलग से Docker Desktop client और engine 29.2.1 पर hello-world container सफल चला।
- **Import** — staging commit `61f64bc` के 8 लेख। 2 published और 6 drafts स्थानीय copy में। दोनों पुराने WordPress drafts का content और status सुरक्षित मिला। आठों लेखों के title, slug, तारीख़, भाषा, excerpt, status और source metadata मिलाए।
- **परीक्षण** — WordPress parser से save/read round trip और Chrome में WordPress की Gutenberg JavaScript से 46 blocks validate किए। 0 invalid। कविता की line breaks, तीनों chapters का क्रम, PNG/WAV के bytes, gallery, callouts, code, quote, list और video reference जाँचे। दोनों published paths और RSS entries मिलीं। Drafts RSS से बाहर रहे।
- **Backup** — निजी `editorlab-database-2027-01-01.zip` में मूल staging SQL, restore-report.json और migration-report.json हैं। दोबारा extract करके तीनों files का मूल से मिलान किया। Archive GitHub पर नहीं है। पहले के Astro backup को भी साथ रखें।
- **आगे की सीमा** — यह आठ लेखों की migration rehearsal है। Final theme के visual layout, chapter navigation, external video playback, legacy redirects और फोन पर वास्तविक authoring की जाँच आगे होगी। Hosted environments में migration या release नहीं की गई।

### 2027-01-02 · `docs/website-progress` · `docs: start staging mobile publishing checks`

- **दायरा** — mobile login, article type, हिंदी, media upload, gallery, caption, video link, draft recovery, preview और publish की जाँच केवल editorlab में। Test post को अंत में draft करें।
- **मॉडल** — यदि अगले हिस्से के लिए छोटा मॉडल पर्याप्त हो, अमित को नाम बताकर उनके बदलने तक रुकें।

### 2027-01-02 · `docs/website-progress` · `feat: add staging-only Gutenberg writing shortcuts`

- **किया** — editorlab तक सीमित Amit Write plugin में चार category shortcuts, हाल के draft और मूल Gutenberg editor जोड़े। स्रोत `amit-write/` में है।
- **जाँच** — staging पर plugin सक्रिय हुआ। 390 px browser में Write खुला और Technology से नया draft सही category के साथ सेव हुआ। आगे media, recovery, preview, publish और rollback जाँचें।

### 2027-01-02 · `docs/website-progress` · `docs: record mobile publishing and recovery test`

- **Mobile Chrome** — 390 × 844 पर Technology चुना, हिंदी और English content डाला और draft सेव किया। Autosave endpoint से 200 मिला। नया marker server और फिर से खोले editor में समान था।
- **Media** — staging fixtures की PNG और WebP फ़ाइलें WordPress media API से upload हुईं। Caption, alt text, inline image, gallery, source और video link reload के बाद सही मिले। Preview width 390 px रही।
- **Publish** — Hostinger Agent का overlay बंद करने के बाद test post 12 को Gutenberg में publish किया। बिना login के article, homepage और RSS तीनों पर HTTP 200 और test title मिला। Post वापस draft किया।
- **अगला** — overlay का स्थायी समाधान staging में जाँचें। वास्तविक फ़ोन की gallery picker और keyboard पर अलग user acceptance बाकी है।

### 2027-01-02 · `docs/website-progress` · `fix: keep the staging writing screen clear on mobile`

- **किया** — Amit Write 0.1.1 में केवल Write और post editor screens पर hosting chatbot के assets dequeue किए। Plugin का scope editorlab पर है।
- **जाँच** — PHP syntax और WordPress update सफल। बिना overlay dismissal के नया browser test चल रहा है।

### 2027-01-02 · `docs/website-progress` · `fix: prevent stale staging RSS after draft rollback`

- **मैन्युअल रास्ता** — [Write](https://staging.amitkyadav.com/editorlab/wp-admin/admin.php?page=amit-write) → Technology, Poetry, Stories या Life → Save draft → Preview → Publish। केवल WordPress editorlab पर article, homepage और RSS अपडेट होते हैं। Astro homepage अलग है।
- **दोबारा परीक्षण** — 390 px Chrome में chatbot के बिना दोनों native Publish controls काम किए। बिना login article, homepage और RSS पर 200 और test title मिले। Test post 12 को draft किया। Anonymous REST 401, article 404 और homepage पर title अनुपस्थित था।
- **RSS** — rollback के बाद एक stale response मिला। 0.1.2 में केवल editorlab feeds पर no-store लगाया। तीन requests में no-store, max-age=0 और test title अनुपस्थित मिला। पहले cache हुई बाहरी copies की expiry अलग हो सकती है।
- **सीमा** — मोबाइल viewport में Gutenberg और WordPress media API से परीक्षण किया। असली फ़ोन का native gallery picker और keyboard अभी user acceptance में हैं। Test photos media library में और लेख draft में है।

### 2027-01-02 · `docs/website-progress` · `docs: start staging preview, revisions and scheduling checks`

- **दायरा** — अलग staging test post से private preview, revision restore, schedule बदलना और रद्द करना, due publication और recovery जाँचें। अंतिम परीक्षण के बाद test article वापस draft करें।

### 2027-01-02 · `docs/website-progress` · `docs: record staging revision restore and cron setup`

- **Private preview** — staging post 20 के दो saved versions की 390 px पर तुलना की। हर बार theme में चुनी हुई प्रति दिखी। बिना login दोनों requests को 404 मिला।
- **Restore** — WordPress के Revisions पेज से पहली प्रति restore की। दूसरी प्रति का पाठ हट गया। Draft status और private preview कायम रहे।
- **Server cron** — hPanel में हर मिनट सिर्फ `staging.amitkyadav.com/editorlab/wp-cron.php` पर चलने वाली job जोड़ी। अन्य cron jobs या site-wide settings में बदलाव नहीं किया। अगला परीक्षण समय पर public release का है।

### 2027-01-02 · `docs/website-progress` · `docs: verify staging scheduling and missed-event recovery`

- **मैन्युअल flow** — Gutenberg में draft सेव करें, View → Preview in new tab से theme preview देखें, ज़रूरत पर Revisions → Restore This Revision इस्तेमाल करें। Publish settings में समय चुनकर Schedule करें।
- **Schedule** — staging test post 20 का समय बदला, फिर पहले schedule को रद्द करके draft में लौटाया। अगला समय Gutenberg UI से `2027-01-02 10:44:01 UTC` पर सेट किया। पहले article 404, anonymous REST 401 और RSS में कोई test item नहीं मिला।
- **Server job** — hPanel output में editorlab की नई minute job का सफल UTC timestamp मिला। निर्धारित समय के बाद लेख, WordPress homepage और RSS में test post मिली। Publication की सटीक latency नहीं मापी गई।
- **Rollback** — post 20 फिर draft है। Anonymous article 404 और REST 401 लौटाते हैं। RSS HTTP 200 में test title नहीं है।
- **Recovery** — अलग स्थानीय staging database में pending future post की cron entry खोने का परीक्षण किया। उसी event को फिर queue किया। WordPress के native hook ने post प्रकाशित की। दूसरा run सुरक्षित रहा। Entry गायब होने के इस मामले की recovery manual है। सामान्य due events editorlab की नई hPanel job से चलते हैं।
- **Preview सीमा** — दोनों saved versions और restore का authenticated theme preview जाँचा। Native preview मौजूदा draft पढ़ता है। Telegram से approval जोड़ते समय उसी revision के लिए अलग validation चाहिए।


### Phase 4A — स्थानीय डिज़ाइन की शुरुआत

- Staging snapshot से प्रकाशित कविताएँ, फ़ॉन्ट और संपर्क चुने। खाली Life और test fixtures की जगह चिह्नित नमूने रखेंगे।
- पहले स्थानीय mobile और desktop preview, फिर अमित की मंज़ूरी। कोई deploy या theme edit नहीं।

### Phase 4A — पहला इंटरैक्टिव प्रीव्यू

- स्थानीय फाइलें `outputs/Amit.html` (offline, embedded fonts and images), `390.png`, `1440.png`, `full.png`, `poem.png`। दूसरे लैपटॉप पर प्रीव्यू के लिए केवल HTML कॉपी करें। GitHub पर सिर्फ़ प्रगति दर्ज है।
- HTML SHA-256 `E518C53499AA98ACDEEF12043BD13B5FA4704A06BA95AE4EC6C0BAA65DD08F3A`।
- [Simon Willison](https://simonwillison.net/) के तकनीकी लेख, [Craig Mod](https://craigmod.com/) के व्यक्तिगत लेखन और [W3C carousel guidance](https://www.w3.org/WAI/tutorials/carousels/) का अध्ययन किया। पहले AI लेख, फिर तीन अन्य सेक्शन के चित्र और सार। ऑटो-प्ले बंद है।
- मूल पाठ “रात और तुम” और “जो सोया नहीं” staging snapshot से हैं। पहले शीर्षक का प्रदर्शन देवनागरी में है। पाँच अन्य लेख और About का परिचय नमूने हैं। चित्र AI से बने हैं। RSS केवल स्थानीय उदाहरण है।
- Chrome/Playwright में 320, 390, 768, 1024 और 1440 px पर carousel controls, keyboard, हिंदी search, QA filter, dark mode toggle और सभी सात लेखों व सेक्शनों की चौड़ाई जाँची। 390 px पर simulated swipe भी पास हुआ। असली फ़ोन पर समीक्षा बाकी है।
- कोई साइट, CMS, theme या deployment नहीं बदला। अगले review में Life के लिए वास्तविक वीडियो लिंक और About का पाठ भी तय करें।

### Phase 4A — तीन डिज़ाइन की तुलना, निर्णय बाकी

- स्थानीय `outputs/Compare.html` में तीनों interactive previews और मोबाइल व्यू हैं। दूसरे लैपटॉप पर यही एक फ़ाइल कॉपी करें। `Mobile.png` और `Desktop.png` में एक साथ तुलना है। GitHub में केवल यह नोट है।
- अस्थायी प्राथमिकता 1. B Tech Digest (अगले लेख और विषय फ़िल्टर), 2. A Illustrated Journal (निजी पहचान और कविता), 3. C Cinematic Magazine (चित्र प्रधान, हर पोस्ट के लिए अच्छे crop की ज़रूरत)। अभी कोई चयन स्वीकृत नहीं हुआ है।
- [The Verge](https://www.theverge.com/) से विषय और खोज, [Craig Mod](https://craigmod.com/) से निजी लेखन, [The Atlantic](https://www.theatlantic.com/world/) से पत्रिका के सेक्शन देखे। [Simon Willison](https://simonwillison.net/) की समयानुसार सूची में दृश्य खोज कम रहेगी और [Josh Comeau](https://www.joshwcomeau.com/) जैसा tutorial केंद्रित ढाँचा दैनिक समाचार के लिए कम उपयुक्त लगा।
- कसौटियाँ मोबाइल पर लेख मिलने की आसानी, AI प्राथमिकता, द्विभाषी पढ़ना, निजी पहचान, विस्तार, चित्र तैयार करने का काम। एक ही सात लेखों के साथ Chrome में 320, 390, 768, 1024 और 1440 px पर परीक्षण। 390 px पर swipe simulation, search, QA filter, theme और article navigation की जाँच। Compare में तीनों से लेख खुले। असली फोन और पाठक परीक्षण बाकी हैं।
- C का व्यक्ति काल्पनिक है। B और C के कवर AI से बने हैं। अगले कदम में अमित की पसंद और प्रतिक्रिया लें। तब तक कोई theme implementation या deployment नहीं।

### Phase 4A — Hybrid D समीक्षा के लिए तैयार

- स्थानीय outputs/Compare.html अब D से खुलता है। A, B और C भी उपलब्ध हैं। D.html, D390.png, D1440.png और D-full.png अलग फ़ाइलें हैं।
- A का लोगो और टाइपोग्राफ़ी, B की सूची और फ़िल्टर, C का कवर और गहरे रंग। कवर का व्यक्ति काल्पनिक है।
- पाँच Chrome viewport पर जाँच, 390 px पर simulated swipe, हिंदी खोज, AI और QA फ़िल्टर, theme और लेख परीक्षण पास हुए। Compare से चारों विकल्पों में लेख खुले। वास्तविक फ़ोन समीक्षा और अमित का चयन बाकी है।
- केवल स्थानीय प्रीव्यू और यह GitHub नोट। कोई implementation या deploy नहीं।

### Phase 4A — D2 समीक्षा

- स्थानीय outputs/Compare-D2.html में A, B, C, D और D2 हैं। D2.html अलग है। D2390.png, D21440.png, D2-phone-full.png, D2-full.png और दोनों dark previews उपलब्ध हैं। केवल यह नोट GitHub पर है।
- दो मूल कविताएँ और छह नमूने। तिथि, अनुमानित पढ़ने का समय, AI अपडेट, विषय फ़िल्टर, बिना फ़ोटो का कवर, All में दोहराव हटाना, परिचय और स्थानीय newsletter demo। असली फोटो की जगह AY है। मोबाइल पर कविता से पहले दो AI अपडेट हैं।
- पाँच Chrome viewport, simulated swipe, हिंदी खोज, फ़िल्टर, डेमो फ़ॉर्म, theme और आठ लेखों की चौड़ाई जाँची। पाँचों विकल्पों से लेख खुले। असली फ़ोन की समीक्षा और अमित की मंज़ूरी बाकी हैं। कोई deployment नहीं।

### Phase 4A — D2 दिशा स्वीकृत, D2.1 प्रीव्यू समीक्षा बाकी

- स्थानीय outputs/Compare-D21.html में A, B, C, D, D2 और D2.1। सीधे D21.html या Poetry-D21.html खोलें। GitHub पर सिर्फ़ यह नोट है।
- मौजूदा Astro ScriptToggle देवनागरी से Roman लिपि देता है। दोनों प्रकाशित कविताओं का शरीर हिंदी में मिला। मूल सुरक्षित है। English अर्थ अलग संपादित संस्करण होगा। डेमो में “रात और तुम” का English नमूना, Roman और साथ में पढ़ने का विकल्प है। “जो सोया नहीं” पर Translation lab → Load sample → Preview → Approve locally आज़माएँ। रीलोड पर अनुवाद का डेमो रीसेट होता है। कोई AI सेवा या CMS जुड़ा नहीं है।
- अलग साइट भाषा और लेख भाषा, AI लेख का हिंदी नमूना, QA, अध्याय, गैलरी, स्थानीय वीडियो, बुकमार्क, पढ़ने के नियंत्रण, फ़िल्टर, खोज, तारीख़ से संग्रह और 404। Newsletter डेमो है। आवाज़ डिवाइस पर निर्भर है।
- Chrome में 320/390/768/1024/1440 px पर अनुवाद, खोज, सेव, Back पर Poetry फ़िल्टर और सामग्री की चौड़ाई जाँची। तुलना में सभी छह विकल्पों से लेख खुले। असली फ़ोन, मीडिया और शेयर की जाँच बाकी है।
- अगली समीक्षा में भाषा नीति और स्क्रीन तय करें। Phase 4B शुरू नहीं हुआ। कोई साइट या CMS परिवर्तन नहीं।

### 2027-01-02 · Phase 4A → 4B तैयारी · केवल दस्तावेज़

- [x] P01–P02 · [EXECUTION-PLAN.md](EXECUTION-PLAN.md) जोड़ा। निर्णय और जाँच सूची का commit `83e72fa251efb47ad35167d18e875c03e9a322cf`। 41 आधिकारिक व प्रोजेक्ट संदर्भ, काम का क्रम, वापसी का तरीका और लागत की सीमाएँ दर्ज हैं।
- [ ] P03–P04 · D2.1 interactions पर अमित की राय, स्वीकृत preview की सुरक्षित प्रति और deploy से अलग code branch। दूसरे लैपटॉप पर केवल GitHub से HTML preview या निजी backups नहीं मिलेंगे।
- [ ] G01–G06 · अनुमति के बाद पहले host और clone जाँचें। पिछले रिकॉर्ड में PHP 8.2.37 था। 8.2 का upstream समर्थन समाप्त है। केवल editorlab के लिए 8.4 और extensions की जाँच करें। साझा PHP सेटिंग नहीं बदलें।
- [ ] C01 से Q6 · सामग्री, भाषा, UI, editor, staging package, QA और rollback। Phase 6–9 के लिए अलग Telegram, स्रोत, local AI और email जाँचें हैं।
- **हर कार्य के बाद** — संबंधित checklist ID, code commit, test result, rollback और अगला कदम दोनों Markdown फाइलों में अद्यतन करें। GitHub read-back और लोकल मिलान करें। मॉडल बदलना उचित हो तो अमित को बताकर रुकें।
- **सीमा** — केवल planning और docs। कोई install, site access, CMS edit, deploy या production परिवर्तन नहीं। पुराने समय और token अनुमान गारंटी नहीं हैं।

## Phase 4B.0 • staging preflight evidence

- REST index, authenticated Site Health and RSS returned HTTP 200. Site URL and Home URL both resolve to HTTPS staging.amitkyadav.com/editorlab. WordPress and uploads are under public_html/staging/editorlab.
- WP 7.2, Ipsum 1.0, Amit Write 0.1.2, PHP 8.2.37, MariaDB 12.3.4 with mysqli. Imagick active. PHP memory, upload and POST limits each 1536M. Execution limit 360 seconds. Site timezone +00:00. Actual permalink /%postname%/. WP_DEBUG and WP_CACHE disabled. Server/CDN cache needs separate verification.
- Local Docker engine responded. Only hello-world was cached. hPanel displayed its security verification screen. Current DB export, full files including hidden configuration, account quotas, host cron, restore proof and PHP 8.4 compatibility remain open. Preserve earlier archives as historical recovery points. Next action: complete hPanel verification on the staging dashboard, then resume G02/G03.

## Phase 4B.0 • Hostinger connector checkpoint

- G01/G02 partial. Authenticated connector confirmed the valid editorlab installation and its dedicated folder. WordPress blog_public=0. PHP 8.4.29 CLI is available with mysqli, curl, mbstring, intl, imagick and zip. Web runtime remains the previously observed PHP 8.2.37.
- G03 partial. Captured private staging database (19 CREATE TABLE statements) and complete editorlab files.tar (260 MiB, 10,848 entries including wp-config.php and .htaccess). Rechecked both SHA-256 on Hostinger. SQL abe48b78d797c46b9ee7b2a9fc247b448902db981bf4edc3430bb09bd9bdd418. TAR 4ba480078f4ac1691c6262ba537b481731bafdf43fbbe4bcd1a48c5890ec4725. Private host directory mode 0700. Use files.tar from SHA256SUMS. The initial gzip attempt was incomplete.
- Next: transfer SQL, TAR and manifest over authenticated file access, verify both hashes on laptop, then isolate and restore. The connector offers shell and upload operations. Local authenticated file download access was not available in this session. G03–G06 remain open.

### Same-machine handoff • Phase 4B.0 restore verified

- Resume from docs/website-progress in work/phase4-tracker. On the original Windows machine the workspace is Documents/Codex/2027-01-01/https-github-com-amitkumary96-amitkyadav-com under the same Windows user. Open this workspace from the new ChatGPT account and read outputs/PROGRESS.md plus outputs/EXECUTION-PLAN.md. Confirm the GitHub branch head. Keep private files local.
- work/private-4b/editorlab.sql and work/private-4b/files.tar match the two SHA-256 values in the preceding Hostinger checkpoint. Check existing hashes before downloading anything. Historical Downloads and work/editorlab.sql match each other but represent an earlier snapshot. A temporary authenticated staging download handler was removed and removal was verified.
- Docker editorlab-4b-restore uses network none. Its local lab DB was restored from this SQL. Fresh extraction of files.tar with local-only config and PHP 8.4.29 booted WordPress 7.2 / Ipsum / MariaDB 12.3.4. All 19 tables passed CHECK TABLE, 1 published post and 4 drafts were counted, both attached media files existed and an existing administrator role passed capability checks. Actual password login remains a separate check. Hostinger lists a cron command targeting the staging WP cron endpoint. SSH status last reported disabled.
- Next: reconcile live counts and outstanding G01/G02/G05 checks, including scope of quotas, private draft access and administrator credential rotation, then stage the folder-scoped PHP handler with independent rollback and verify via web Site Health. Local PHP compatibility evidence and backup restore are reusable. Phase 4B.0 remains in progress.

### Phase 4B.0 • Staging web PHP and rollback

| Check | Result |
|---|---|
| Local backup and restore (G03) | PASS. Previously verified SQL and TAR hashes still match. Isolated restore and staging both show one published post and four drafts. Two restored attachments resolve to files. Existing admin session works on staging. Password-based login to the clone was not tested. |
| Scoped PHP and rollback (G04) | PASS for the web runtime and read-only smoke test. Site Health reported 8.2.37 → 8.4.29 → 8.2.37. The only host edit was the temporary PHP handler in editorlab/.htaccess. The full file listing matched its original after rollback. REST index, RSS, login page, editor list and media library returned 200 in all three states. Upload, fresh login and due schedule regression under PHP 8.4 remain open. |
| Draft privacy and cron (G05) | All four staged drafts returned authenticated preview 200, anonymous preview 404 and anonymous REST 401 after rollback. Earlier connector evidence shows blog_public=0 and the staging cron entry. Password rotation has not been independently confirmed. |
| Host limits (G01/G02/G06) | PHP memory, upload and POST each 1536M. Execution limit 360 seconds. Account quotas, worker limits, CDN behavior and recent error counts were not verified. Treat PHP numbers as upper bounds, not package acceptance. |

The locally verified backup stays in work/private-4b. Use the hashes above when resuming on this machine. Remaining host gates apply to staging deployment. Independent local work can proceed under the next authorized phase. Final observed staging runtime after rollback is PHP 8.2.37.

### Phase 4B.0 • PHP 8.4 functional verification

| Check | Evidence |
|---|---|
| Runtime and rollback (G04) | WordPress Site Health confirmed 8.4.29 in editorlab with the folder-scoped handler. The temporary handler was removed after testing. The rollback probe confirmed 8.2.37 and working REST, RSS and admin pages. The restored .htaccess matched the archived file, and the post counts returned to one published and four drafts. |
| Fresh authentication | A generated disposable subscriber signed in with a fresh non-authenticated session and opened its WordPress profile. Removed the subscriber after the test. Existing administrator credentials were not used for the fresh login test. |
| Media upload | Uploaded a PNG through the authenticated WordPress media API. The attachment URL returned HTTP 200 and WordPress reported five generated sizes. Removed the test attachment. |
| Scheduled publishing | Scheduled for 2027-01-02 17:03:41 UTC. Anonymous REST returned 401 before the deadline. At 17:05:04 UTC, anonymous REST showed publish and the article returned HTTP 200. Removed the temporary article. The connector showed the editorlab cron configured for every minute. Exact second of publication and which request executed the due event were not measured. |
| Effective editorlab limits (G02/G06) | Site Health on PHP 8.4.29 showed 256 MB upload, 256 MB POST, 512 MB PHP memory and 300 seconds execution time, with Imagick and mysqli active. These are runtime caps. A small PNG was tested. No testing at quota limits. |
| Shared hosting plan | Connector reported Premium v2. Hostinger lists Web Premium at one CPU core, 2 GB RAM, 20 GB disk, 400,000 inodes, 40 PHP workers and 12,288 KB/s I/O. These are published plan figures. Account-specific assigned quotas and current headroom were not independently readable through the connector. [Hostinger plan limits](https://www.hostinger.com/support/6976044-parameters-and-limits-of-hosting-plans-in-hostinger/) |

Resume from this docs branch and the existing verified local backup. Phase 4B.0 functional tests are complete. Account resource headroom and confirmation of earlier credential rotation remain deployment checks. No permanent PHP change was part of this verification.

### Phase 4B.1 • D2.1 content contract and local rehearsal

- Code is on [feature/d21-content-contract](https://github.com/amitkumary96/amitkyadav.com/tree/feature/d21-content-contract) at fafe15b, branched from 8b8575b. Resume code work on that branch. Deployment workflows are separate.
- Registered Technology, Poetry, Stories and Life as a section registry matching legacy category slugs, with a separate topics taxonomy and private typed metadata for language, editorial review, series, sources, media and homepage selection. Topics do not own permalinks. Publisher enforcement, editor controls and language pairing come later.
- Fresh network-isolated PHP 8.4 clone lab42 imported the verified editorlab SQL. The backfill found five unmarked posts and applied zero changes. Six repository fixtures were then seeded locally, including two poems, one Roman Hindi draft and three story chapters. Applied six metadata records, then zero on rerun. Core post data, whitespace, date, status, categories and permalink settings matched before and after. Anonymous REST kept drafts and private fields hidden. Chapter sequence verified. An author edit blocked the old manifest and was still flagged after dry-run refresh.
- Source: core post fields plus Astro path, language and series metadata. Manifest ties a stable path to an existing post ID, checksum and same-database featured attachment ID. Full Astro ingestion, cross-environment media remapping and all-eight fixture media/Gutenberg revision regression are still open. Hostinger onboarding emits a PHP 8.4 deprecation warning on the clone. Bootstrap diagnostics are routed away from the JSON manifest.
- Same-machine rerun evidence lives under work/private-4b. The original SQL and TAR are reusable and were not modified. Locally run only in a separate network-isolated clone. Phase 4B.1 remains open for the full content fixture matrix.

### Phase 4B.1 • Full local Astro and Gutenberg rehearsal

- Restored the existing editorlab archive and SQL into a fresh trial database for a loopback-only WordPress 7.2 run. Browser DNS was limited to loopback and WordPress external HTTP and cron were disabled. Native PHP 8.2.37 / MariaDB 12.3.2 was used for the browser rehearsal. The earlier isolated PHP 8.4 run remains documented above.
- Imported the eight items from the archived Astro snapshot, including both published poems, all six drafts and all three ordered chapters. The local fixture importer reused the existing category slugs to avoid poet-2. Confirmed the two legacy poem paths, source dates, stanza breaks and two-item imported RSS scope. Kept the existing draft content.
- Cover PNG and WAV source/copy hashes matched. Both served over local HTTP. The PNG generated derivative sizes. Checked gallery, alt text, captions, code, callouts and the embedded video reference in the fixture markup. External video playback and frontend OG output were outside the local checks.
- D2.1 metadata backfill applied eight records and zero on rerun. The before/after snapshot matched for core content, status, dates, category, thumbnail and permalink settings. Anonymous REST kept the drafts and private metadata hidden. Earlier stale-manifest conflict check remains valid.
- Chrome/Gutenberg reopened all eight imported posts and validated 46 blocks. On the component reference draft, saved two title revisions, reopened the editor, restored an earlier version through the native WordPress Revisions screen and confirmed content bytes and draft status were preserved.
- Feature branch checkpoint 4d35d76 accepts a loopback database with a port. Same-machine scripts work/complete41.cjs and work/browser-complete41.cjs plus work/private-4b/matrix.json preserve test evidence. No archive or credentials committed. Phase 4B.1 local acceptance complete. Next planned section is 4B.2 language pairing and publication rules.

### Phase 4B.2 • Local bilingual publishing checkpoint

- [x] Started from tracker 6a551ff and feature baseline 4d35d76. Feature commit 7c3fef4 contains the local-only module and the WordPress integration test. The restored editorlab database was copied into a fresh loopback trial for each run. No hosting configuration or deployment branch was changed.
- [x] English to Hindi, Hindi to English and Roman Hindi to English pairing. Two simultaneous PHP requests returned the same working draft. Trash and restore retained its identity. The English poem draft starts empty for the author to write independently.
- [x] Original-only publication, pair preflight, approved pair release, role and ownership checks, authenticated preview of both editions, anonymous draft REST denial. Source summary or term changes, referenced image alt text, translation edits and native revision restore invalidate approval. A saved translation stays private while a stable public post holds the last approved edition.
- [x] Mobile-width Chrome on WordPress 7.2, PHP 8.2.37, MariaDB 12.3.2: logged in, opened both theme previews, approved, published and scheduled using the Asia/Kolkata time input. Native future status stores UTC. A translation-specific WP-Cron callback checks approval and reviewer capabilities at execution. Local tests advanced the due timestamp and invoked the actual callback for early, stale and approved jobs. Hosting scheduler timing still requires a separate staging run.
- [ ] Remaining 4B.2 acceptance: public route and canonical collision tests, reciprocal language links and discovery checks across feeds/search/sitemaps, independent UI locale and Roman reading mode for both archived poems. Exercise partial pair-release recovery, permanent deletion/replacement, interrupted jobs, autosaves, and the existing Amit Write plugin alongside the new editor workflow before staging. The local module currently requires activation in a local environment.
- Resume on the same machine using work/test42.cjs and work/browser42.cjs with work/phase4-tracker on feature/d21-content-contract. Run node work/test42.cjs with the existing local backup and native PHP permissions. Windows sandbox PHP reported is_readable=false even though the header was readable; the native run activated the plugin normally. Keep private trial databases, credentials, logs and archives out of Git.

### Phase 4B.2 • Local acceptance follow-up

- Resumed at ce26917 and restored the existing private editorlab backup to a fresh loopback WordPress 7.2 trial using PHP 8.2.37 and MariaDB 12.3.2. Re-imported all eight fixtures and applied their content metadata. Feature checkpoint 938fc94 is on feature/d21-content-contract.
- Checked English and Hindi article URLs, existing page precedence on route collision, reciprocal public language links and self-canonicals. Native WordPress search, RSS and sitemap included both released editions and excluded the private fixture. Existing poem URLs served both original poems.
- Both archived poems switched to Roman Hindi and back with their stanza breaks intact. Verified रात → raat and the manual override. The reading language lives on the content element. WordPress retains its UI locale.
- Simulated a failed translation write after the original published. The failed snapshot rolled back and retry published one replacement. A deleted public snapshot required fresh approval. Native Gutenberg autosave left the saved source and review stamp unchanged.
- Mobile Chrome covered preview, approval, publish, IST schedule confirmation and the Amit Write Technology shortcut through a Gutenberg save and Hindi draft creation. Amit Write's existing editorlab check is preserved, with an explicit loopback test opt-in.
- Resume with work/test42-full.cjs, work/browser42.cjs and work/public42.cjs. The runner reuses the private backup and existing local runtimes. The next work package is 4B.3 for the D2.1 screens. Hosting scheduler and deployment verification remain in scope for authorized staging validation.
