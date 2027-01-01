# amitkyadav.com — योजना और प्रगति

**स्थिति • Phase 0 जारी है।** 1 जनवरी 2027 को सभी 12 product निर्णय स्वीकृत हुए। मौजूदा साइट Astro पर है। नई तकनीक का चुनाव hosting और वास्तविक फ़ोन के परीक्षण के बाद होगा।

**अगला काम** — दूसरे draft का preview, anonymous visibility, cron और वास्तविक फ़ोन पर editor अनुभव जाँचें।

## स्वीकृत योजना

| चरण | प्राथमिकता | काम और पूरा होने की कसौटी |
|---|---|---|
| 0 • जारी | P0 | Hosting audit, Gutenberg और दूसरे editor का मोबाइल परीक्षण, architecture का अंतिम निर्णय |
| 1 • बाकी | P0 | Files, URLs, metadata, media और RSS की सूची, backup और isolated restore। Migration के बाद पुरानी links, series, audio और MDX blocks मिलाएँ। |
| 2 • बाकी | P0 | आसान login, mobile editor, autosave/recovery, images, captions, gallery, video links, हिंदी और manual publishing |
| 3 • बाकी | P0 | वास्तविक template में private preview, revisions, restore, schedule बदलना/रद्द करना और missed jobs की recovery |
| 4A • बाकी | P0 | पहले sample content से local responsive HTML prototype दिखाएँ। मोबाइल और desktop पर homepage, swipe carousel, Technology, कविता, Stories, Life, About, footer और article preview देखें। Feedback के बाद अमित की स्वीकृति लें। |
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
| Hosting • आंशिक पुष्टि | hPanel में personal site और staging की पहचान, plan capacity, PHP options, weekly backups, MySQL, Add database और Cron Jobs के minute विकल्प देखे। अलग DB slot, DB engine version, test root isolation, outbound HTTPS, cron execution और restore अभी सत्यापित करने हैं। [WordPress requirements](https://wordpress.org/requirements/) के साथ तुलना करें। PHP version का बदलाव केवल अलग test environment में जाँच के बाद विचार करें। |
| Gutenberg | [WordPress Playground](https://playground.wordpress.net/?url=%2Fwp-admin%2Fpost-new.php) में 390 px पर नया लेख, title, paragraph, Preview और Publish controls मिले। Automated input में focus editor body पर रहा और sample text की पुष्टि नहीं हुई। हिंदी typing का परिणाम अनिर्णीत है। |
| वैकल्पिक editor | [Quill demo](https://quilljs.com/) में 390 px emulation पर हिंदी की दो पंक्तियाँ दर्ज हुईं। पूरे demo editor की scroll width 346 और client width 299 px थी। अपने sample पर layout फिर जाँचें। Quill custom editor की library है, पूरा CMS बनाने का काम अलग होगा। |
| फ़ोन पर acceptance | दोनों में हिंदी कविता के दो अंतरे और फोटो, caption व source link वाला AI लेख आज़माएँ। Keyboard, autosave, बंद करके reopen, edit और preview जाँचें। पुराने MDX gallery/code और audio का conversion जाँचें। अमित की usability स्वीकृति और hosting जाँच के बाद ही विकल्प तय करें। |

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
