<?php

return [
  /*
  |--------------------------------------------------------------------------
  | Barangay First Time Job Seeker — Data Standards (Philippines)
  | Aligned with RA 11261 (First Time Jobseekers Assistance Act) and
  | standard barangay certification / residency record fields.
  |--------------------------------------------------------------------------
  */

    'legal_basis' => 'Republic Act No. 11261 — First Time Jobseekers Assistance Act (free documents & fees)',

    'education_levels' => [
        'No Formal Education',
        'Elementary Level',
        'Elementary Graduate',
        'High School Level',
        'High School Graduate',
        'Senior High School Graduate',
        'Vocational / Technical Course',
        'College Level',
        'College Graduate',
        'Postgraduate',
    ],

    'civil_statuses' => ['Single', 'Married', 'Widowed', 'Separated', 'Divorced'],

    'genders' => ['Male', 'Female', 'Other'],

    'purposes' => [
        'Local Employment',
        'Overseas Employment',
        'Government Exam',
        'Apprenticeship / OJT',
        'Skills Training',
        'Other',
    ],

    'valid_id_types' => [
        'PhilSys National ID',
        'UMID',
        'Drivers License',
        'Passport',
        'Voters ID',
        'Postal ID',
        'School ID',
        'Other Government ID',
    ],

    'required_documents' => [
        'has_birth_certificate' => 'Birth Certificate (PSA / LCRO copy)',
        'has_valid_id' => 'Valid Government-Issued ID',
        'has_proof_of_residency' => 'Proof of Residency in Barangay',
        'has_photo_2x2' => 'Recent 2x2 ID Photo',
    ],

    'optional_documents' => [
        'has_barangay_clearance' => 'Barangay Clearance (if previously required)',
    ],

    'requirements' => [
        'Applicant must be a bonafide resident of the barangay for at least 6 months.',
        'Must certify as first-time job seeker — never been employed (RA 11261).',
        'All barangay certifications for first-time job seekers are FREE of charge.',
        'Processing time: 1 to 3 working days upon complete requirements.',
        'Certification validity: 6 months from date of issue.',
        'ATS score is computed automatically for barangay assessment.',
    ],

    'certification_validity_months' => 6,
];
