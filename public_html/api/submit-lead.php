<?php
/**
 * API: Submit Lead & Create Pending Booking Record
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Method not allowed.'], 405);
}

$raw = file_get_contents('php://input');
$input = json_decode($raw, true);
if (!is_array($input)) {
    $input = $_POST;
}

if (!verifyCsrfToken($input['csrf_token'] ?? '')) {
    jsonResponse(['success' => false, 'message' => 'Security session expired. Please refresh and try again.'], 403);
}

$fullName = cleanString($input['full_name'] ?? '', 120);
$mobile = normalizeIndianPhone($input['mobile'] ?? '');
$whatsappRaw = cleanString($input['whatsapp'] ?? '', 20);
$whatsapp = $whatsappRaw !== '' ? normalizeIndianPhone($whatsappRaw) : $mobile;
$city = cleanString($input['city'] ?? '', 100);
$propertyType = cleanString($input['property_type'] ?? '', 80);
$mainConcern = cleanString($input['main_concern'] ?? '', 120);
$concernNotes = cleanString($input['concern_notes'] ?? '', 1000);
$consultationMode = cleanString($input['consultation_mode'] ?? 'Online', 60);
$preferredSchedule = cleanString($input['preferred_schedule'] ?? '', 120);
$contactConsent = 1;
$marketingConsent = 0;

$errors = [];
if (mb_strlen($fullName) < 2) {
    $errors['full_name'] = 'Please enter your full name.';
}
if (!isValidIndianMobile($mobile)) {
    $errors['mobile'] = 'Please enter a valid 10-digit Indian mobile number.';
}
if ($whatsappRaw !== '' && !isValidIndianMobile($whatsapp)) {
    $errors['whatsapp'] = 'Please enter a valid 10-digit WhatsApp number or leave blank.';
}
if (mb_strlen($city) < 2) {
    $errors['city'] = 'Please enter your city or town.';
}

$allowedPropertyTypes = [
    'Residential Home',
    'Apartment / Flat',
    'Plot / Land',
    'Office',
    'Shop / Showroom',
    'Factory / Industrial Property',
    'Hotel / Resort',
    'Other',
];
if (!in_array($propertyType, $allowedPropertyTypes, true)) {
    $errors['property_type'] = 'Please select a valid property type.';
}

$allowedConcerns = [
    'Existing Home Vastu',
    'New Home Construction',
    'Property / Plot Purchase',
    'Business / Office Vastu',
    'Commercial / Industrial Vastu',
    'Pyramid Vastu Enquiry',
    'General Vastu Guidance',
    'Other',
];
if (!in_array($mainConcern, $allowedConcerns, true)) {
    $errors['main_concern'] = 'Please select your main Vastu concern.';
}

if (!empty($errors)) {
    jsonResponse(['success' => false, 'message' => 'Please review the highlighted fields.', 'errors' => $errors], 422);
}

$pdo = getDbConnection();
if (!$pdo) {
    jsonResponse([
        'success' => false,
        'code' => 'DB_NOT_CONFIGURED',
        'message' => 'Database connection is awaiting configuration in includes/config.php.',
    ], 503);
}

$utmSource = cleanString($input['utm_source'] ?? '', 120);
$utmMedium = cleanString($input['utm_medium'] ?? '', 120);
$utmCampaign = cleanString($input['utm_campaign'] ?? '', 150);
$utmContent = cleanString($input['utm_content'] ?? '', 150);
$utmTerm = cleanString($input['utm_term'] ?? '', 150);
$fbclid = cleanString($input['fbclid'] ?? '', 255);

$leadSource = $utmSource !== '' ? $utmSource : ($fbclid !== '' ? 'Meta Ads' : 'Direct / Organic');
$bookingCode = generateBookingCode();
$accessToken = generateAccessToken();

$sql = 'INSERT INTO bookings (
    booking_code, access_token, full_name, mobile, whatsapp, city,
    property_type, main_concern, concern_notes, consultation_mode, preferred_schedule,
    contact_consent, marketing_consent, amount_inr, currency, payment_status,
    lead_source, utm_source, utm_medium, utm_campaign, utm_content, utm_term, fbclid
) VALUES (
    :booking_code, :access_token, :full_name, :mobile, :whatsapp, :city,
    :property_type, :main_concern, :concern_notes, :consultation_mode, :preferred_schedule,
    :contact_consent, :marketing_consent, :amount_inr, :currency, :payment_status,
    :lead_source, :utm_source, :utm_medium, :utm_campaign, :utm_content, :utm_term, :fbclid
)';

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':booking_code'       => $bookingCode,
    ':access_token'       => $accessToken,
    ':full_name'          => $fullName,
    ':mobile'             => $mobile,
    ':whatsapp'           => $whatsapp,
    ':city'               => $city,
    ':property_type'      => $propertyType,
    ':main_concern'       => $mainConcern,
    ':concern_notes'      => $concernNotes,
    ':consultation_mode'  => $consultationMode,
    ':preferred_schedule' => $preferredSchedule,
    ':contact_consent'    => $contactConsent,
    ':marketing_consent'  => $marketingConsent,
    ':amount_inr'         => OFFER_PRICE_INR,
    ':currency'           => OFFER_CURRENCY,
    ':payment_status'     => 'pending',
    ':lead_source'        => $leadSource,
    ':utm_source'         => $utmSource,
    ':utm_medium'         => $utmMedium,
    ':utm_campaign'       => $utmCampaign,
    ':utm_content'        => $utmContent,
    ':utm_term'           => $utmTerm,
    ':fbclid'             => $fbclid,
]);

jsonResponse([
    'success' => true,
    'booking_code' => $bookingCode,
    'access_token' => $accessToken,
    'amount_inr' => OFFER_PRICE_INR,
    'currency' => OFFER_CURRENCY,
]);
