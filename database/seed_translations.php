<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

use Argal\Database;

$pdo = Database::connection();

// Comprehensive EN / HI UI, navigation, footer, CTA, form, validation & cookie dictionary
// Zero fabricated official Hindi company names or legal wording
$pairs = [
    // Navigation
    ['nav', 'navHome', 'Home', 'होम'],
    ['nav', 'navAbout', 'About', 'हमारे बारे में'],
    ['nav', 'navBusiness', 'Business Verticals', 'व्यापार क्षेत्र'],
    ['nav', 'navRenewables', 'Renewable Energy', 'अक्षय ऊर्जा'],
    ['nav', 'navPowerGrid', 'Power & Grid', 'पावर एवं ग्रिड'],
    ['nav', 'navInfra', 'Infrastructure', 'अवसंरचना'],
    ['nav', 'navEpc', 'EPC & Engineering', 'ईपीसी एवं इंजीनियरिंग'],
    ['nav', 'navTech', 'Technology', 'प्रौद्योगिकी'],
    ['nav', 'navProjects', 'Projects', 'परियोजनाएं'],
    ['nav', 'navCorporate', 'Corporate', 'कॉर्पोरेट'],
    ['nav', 'navGlobal', 'Global Presence', 'वैश्विक उपस्थिति'],
    ['nav', 'navInvestors', 'Investors & Partners', 'निवेशक एवं भागीदार'],
    ['nav', 'navContact', 'Contact', 'संपर्क'],
    ['nav', 'searchPlaceholder', 'Search solar, BESS, tenders, infrastructure, projects...', 'सौर, बीईएसएस, निविदाएं, अवसंरचना, परियोजनाएं खोजें...'],
    ['nav', 'searchBtn', 'Search', 'खोजें'],
    // Hero & Home
    ['hero', 'heroHeadline', 'Engineering Clean Energy & Next-Generation Infrastructure', 'स्वच्छ ऊर्जा और आधुनिक अवसंरचना का निर्माण'],
    ['hero', 'heroSub', "Delivering integrated renewable energy, power transmission, engineering and infrastructure development solutions for India's evolving energy ecosystem and global markets.", 'भारत के विकसित होते ऊर्जा पारिस्थितिकी तंत्र और वैश्विक बाजारों के लिए एकीकृत अक्षय ऊर्जा, विद्युत पारेषण, इंजीनियरिंग और अवसंरचना विकास समाधान।'],
    ['hero', 'ctaCapabilities', 'Explore Our Capabilities', 'हमारी क्षमताएं देखें'],
    ['hero', 'ctaPortfolio', 'Explore Project Portfolio', 'परियोजना पोर्टफोलियो देखें'],
    ['hero', 'corpIntroTag', 'Corporate Overview', 'कॉर्पोरेट परिचय'],
    ['hero', 'corpIntroTitle', 'Built for Institutional Scale, Technical Rigor & Long-Term Stewardship', 'संस्थागत पैमाने, तकनीकी दक्षता और दीर्घकालिक विकास के लिए निर्मित'],
    ['hero', 'corpIntroCopy', 'Argal Renewable Energy & Infrastructure Development Pvt. Ltd. is structured to partner with government departments, public sector undertakings (PSUs), utilities, IPPs, international financial institutions, and EPC consortia across the full energy and civil infrastructure lifecycle.', 'Argal Renewable Energy & Infrastructure Development Pvt. Ltd. सरकारी विभागों, पीएसयू, डिस्कॉम, आईपीपी, निवेशकों और वैश्विक ईपीसी साझेदारों के साथ स्वच्छ ऊर्जा एवं बुनियादी ढांचे के विकास हेतु समर्पित है।'],
    ['hero', 'proposedLabel', 'PROPOSED PROJECT OPPORTUNITY', 'प्रस्तावित परियोजना अवसर (PROPOSED)'],
    ['hero', 'proposed250Title', 'Proposed 250 MW Utility-Scale Solar Power Project', 'प्रस्तावित 250 मेगावाट यूटिलिटी-स्केल सौर ऊर्जा परियोजना'],
    ['hero', 'proposed250Note', 'Strictly labelled PROPOSED. Site location, off-take structure, client identity, and commissioning schedule are editable placeholders pending formal verification and approval.', 'यह परियोजना स्पष्ट रूप से PROPOSED (प्रस्तावित) के रूप में चिह्नित है। स्थान, क्लाइंट और समय-सीमा सत्यापन के अधीन संपादन योग्य प्लेसहोल्डर हैं।'],
    // Common UI / Footer / Forms
    ['ui', 'skipToContent', 'Skip to main content', 'मुख्य सामग्री पर जाएं'],
    ['ui', 'exploreMore', 'Explore', 'अधिक देखें'],
    ['ui', 'contactOffice', 'Contact Office', 'कार्यालय से संपर्क करें'],
    ['ui', 'officialEmail', 'Official Email', 'आधिकारिक ईमेल'],
    ['ui', 'rightsReserved', 'All Rights Reserved.', 'सर्वाधिकार सुरक्षित।'],
    // Forms & Validation
    ['form', 'formTypeLabel', 'Enquiry / Registration Type *', 'पूछताछ / पंजीकरण प्रकार *'],
    ['form', 'formFullName', 'Full Name *', 'पूरा नाम *'],
    ['form', 'formEmail', 'Official Email *', 'आधिकारिक ईमेल *'],
    ['form', 'formPhone', 'Phone Number *', 'फ़ोन नंबर *'],
    ['form', 'formOrg', 'Organization / Role *', 'संगठन / पद *'],
    ['form', 'formSubject', 'Subject / Reference (Optional)', 'विषय / संदर्भ (वैकल्पिक)'],
    ['form', 'formMessage', 'Message / Details *', 'संदेश / विवरण *'],
    ['form', 'formSubmit', 'Submit Securely', 'सुरक्षित रूप से भेजें'],
    ['form', 'formConsent', 'I consent to storing this submission to respond to my enquiry.', 'मैं अपनी पूछताछ का उत्तर देने हेतु इस प्रविष्टि को सहेजने की सहमति देता/देती हूँ।'],
    ['form', 'spamPrompt', 'Spam Protection: What is', 'स्पैम सुरक्षा: योग क्या है'],
    // Cookie Banner
    ['cookie', 'cookieTitle', 'Cookie & Privacy Preferences', 'कुकी एवं गोपनीयता प्राथमिकताएं'],
    ['cookie', 'cookieAccept', 'Accept', 'स्वीकार करें'],
    ['cookie', 'cookieEssential', 'Essential Only', 'केवल आवश्यक'],
];

$stmt = $pdo->prepare(
    "INSERT INTO translations (locale, translation_group, translation_key, translation_value, status)
     VALUES (:loc, :grp, :key, :val, 'published')
     ON DUPLICATE KEY UPDATE translation_value = VALUES(translation_value), translation_group = VALUES(translation_group)"
);

$count = 0;
foreach ($pairs as [$grp, $key, $en, $hi]) {
    $stmt->execute([':loc' => 'en', ':grp' => $grp, ':key' => $key, ':val' => $en]);
    $stmt->execute([':loc' => 'hi', ':grp' => $grp, ':key' => $key, ':val' => $hi]);
    $count += 2;
}

echo "OK: Seeded {$count} EN/HI translation rows (" . count($pairs) . " keys) into MySQL.\n";
