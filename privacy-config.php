<?php
// DPDP settings shared by privacy-policy.php, privacy-policy-hi.php, data-request.php and consent-block.php.
// Edit the details here once; every page updates.
//
// TODO (client): fill in the Grievance Officer's full name (it can be Dr. Sruthi Alla).
// Until it is filled in, the pages show the role and the clinic's contact details instead.

$org = [
    'brand'     => 'Nyra Skin Clinic',
    'doctor'    => 'Dr. Sruthi Alla',
    'addresses' => [
        'Madhapur: 5th Floor, Jayashuda Heights, 100 FT Road, Ayappa Society, Madhapur, Hyderabad, Telangana',
        'Kokapet: 215, Kokapet One Mall, CBIT Road, Kokapet, Hyderabad 500075, Telangana',
    ],
    'phone'     => '+91 8977277299',
    'email'     => 'nyraskincare3456@gmail.com',
];

$grievance = [
    'name'     => '', // e.g. 'Dr. Sruthi Alla'
    'email'    => 'nyraskincare3456@gmail.com',
    'phone'    => '+91 8977277299',
    // Same as the clinic's opening hours in the footer.
    'hours'    => 'Madhapur: 4:00 pm to 8:00 pm, every day except Wednesday; Kokapet: 12:00 pm to 2:00 pm, Monday to Saturday (IST)',
    'hours_hi' => 'माधापुर: बुधवार को छोड़कर हर दिन शाम 4:00 से रात 8:00 बजे; कोकापेट: सोमवार से शनिवार, दोपहर 12:00 से 2:00 बजे (IST)',
];

// Shown as "Last updated" on the policy pages. Change it whenever the policy text changes,
// and bump $consentVersion at the same time so each submission records which version was agreed to.
$policyUpdated   = '23 November 2026';
$policyUpdatedHi = '23 नवंबर 2026';
$consentVersion  = '2026-11';

// The site's enquiry forms post to con.php on the server (not in this repository).
// The data rights form uses the same handler; its request details are also written into the message.
$formEndpoint = 'con.php';

if (!function_exists('h')) {
    function h($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }
}
