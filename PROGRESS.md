# amitkyadav.com — योजना और प्रगति

**लक्ष्य:** फ़ोन से आसानी से लिखना, हर पोस्ट को वेबसाइट के असली लेआउट में देखकर प्रकाशित करना, और बिना अतिरिक्त खर्च के AI-केंद्रित पर्सनल वेबसाइट चलाना।

**वर्तमान स्थिति:** मौजूदा व्यवस्था की समीक्षा पूरी है। नया CMS चुनना, redesign और automation अभी बाकी हैं।
**अगला काम:** staging पर अलग से Pages CMS Free का मोबाइल परीक्षण। एक हिंदी कविता और फोटो वाली एक पोस्ट के साथ लिखना, ड्राफ्ट फिर खोलना और formatting जाँचना। अंतिम चुनाव अमित के फ़ोन पर परीक्षण के बाद होगा।
**काम जारी रखने की जगह:** शुरुआती दस्तावेज़ `docs/website-progress` branch में है। नया सत्र शुरू करते समय सबसे हाल की pushed working branch पर यह फ़ाइल और नीचे की आखिरी प्रविष्टि पढ़ें।

## योजना

| चरण | स्थिति | पूरा कब माना जाएगा |
| --- | --- | --- |
| 1. मौजूदा publishing व्यवस्था समझना | पूरा | Production और staging के editor, branches और deploy का रास्ता पहचाना गया। |
| 2. मोबाइल editor चुनना | बाकी | बिना token paste किए login हो। हिंदी keyboard, फोटो, caption, कविता के अंतरे और पुरानी MDX पोस्ट को दोबारा सेव करने का परीक्षण हो। |
| 3. हर पोस्ट का preview और publish | बाकी | ड्राफ्ट public feed से बाहर रहे। फ़ोन पर उसी revision का Astro preview दिखे। बदलाव के बाद नया preview मिले। मंज़ूरी और सफल deploy के बाद live link मिले। Pages CMS Free में पूरा built-in live preview शामिल नहीं है। |
| 4. हिंदी और English | बाकी | मूल भाषा और वैकल्पिक reviewed translation जुड़े हों। कविता का Roman Hindi विकल्प अलग पहचाना जाए। |
| 5. Homepage और reading pages | बाकी | पहली स्क्रीन पर आज का AI Brief और अमित का परिचय हो। उसके बाद Personal और फिर QA को जगह मिले। About सीधे खुले। फ़ोन पर असली पोस्ट से जाँच हो। |
| 6. रोज़ का AI Brief और Personal workflow | बाकी | चुने हुए स्रोतों की नई खबरें एक draft अंक में जुटें, दोहराए links हटें और review के बाद publish हो। Instagram का अपना caption और फोटो लेकर Personal पोस्ट बन सके। |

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
