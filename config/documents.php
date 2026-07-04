<?php

return [
    'standard_requirements' => [
        'Valid Government-Issued ID',
        'Community Tax Certificate (Cedula) - for current year',
        'Note: All documents are FREE of charge',
        'Processing Time: 1-3 business days',
    ],

    'important_reminders' => [
        'Bring original copies of all required documents when claiming.',
        'All barangay documents are FREE - no processing fees.',
        'Clearance validity: 6 months to 1 year.',
        'Office hours: Monday to Friday, 8:00 AM - 5:00 PM.',
        'You will receive an SMS/Email notification when your document is ready for pickup.',
    ],

    'civil_statuses' => ['Single', 'Married', 'Widowed', 'Separated', 'Divorced', 'Annulled'],

    'genders' => ['Male', 'Female', 'Other'],

    'status_remarks' => [
        'pending' => 'Your {card_label} request is pending review by the barangay office.',
        'approved' => 'Your {card_label} has been approved. You may claim your certificate at the barangay office during office hours.',
        'rejected' => 'Your {card_label} request has been rejected. Please visit the barangay office for assistance.',
        'completed' => 'Your {card_label} has been printed and is ready for pickup at the barangay office.',
    ],

    'types' => [
        'Barangay Clearance' => [
            'slug' => 'barangay-clearance',
            'card_label' => 'Barangay Clearance',
            'icon' => 'clearance',
            'description' => 'Certificate of good moral character and residency for employment, travel, or legal purposes.',
            'purposes' => [
                'Employment',
                'Business Registration',
                'School Requirements',
                'Government Transactions',
                'Loan Application',
                'Travel/Visa Application',
                'Legal Purposes',
                'Other',
            ],
            'fields' => ['gender', 'civil_status', 'purpose_type', 'address_type', 'purok_id', 'full_address'],
            'purpose_allows_other' => true,
            'requires_additional_details' => false,
            'structured_form' => true,
            'purpose_label' => 'Purpose of Barangay Clearance',
            'printable' => true,
        ],
        'Indigency Certification' => [
            'slug' => 'indigency-certification',
            'card_label' => 'Certificate of Indigency',
            'icon' => 'indigency',
            'description' => 'Certifies financial need for medical, educational, or government assistance programs.',
            'purposes' => [
                'Medical / Hospital Aid',
                'Educational Assistance',
                'Legal Services',
                'Financial and Welfare Assistance',
                'Burial Assistance',
                'Employment and General Requirements',
                'Other',
            ],
            'fields' => ['gender', 'civil_status', 'purpose_type', 'address_type', 'purok_id', 'full_address'],
            'purpose_allows_other' => true,
            'requires_additional_details' => false,
            'structured_form' => true,
            'purpose_label' => 'Purpose of Barangay Indigency',
            'genders' => ['Male', 'Female'],
            'printable' => true,
        ],
        'Residency Certification' => [
            'slug' => 'residency-certification',
            'card_label' => 'Certificate of Residency',
            'icon' => 'residency',
            'description' => 'Official proof that you are a bonafide resident of the barangay.',
            'purposes' => ['Proof of Residency', 'School Enrollment', 'Utility Application', 'Legal Purpose', 'Other'],
            'fields' => ['purpose_type', 'years_of_residency', 'purok', 'full_address', 'previous_address'],
        ],
        'Business Permit' => [
            'slug' => 'business-permit',
            'card_label' => 'Business Permit',
            'icon' => 'business',
            'description' => 'Barangay clearance and certification for business operation within the barangay.',
            'purposes' => ['New Business', 'Business Renewal', 'Home-Based Business', 'Other'],
            'fields' => ['purpose_type', 'business_name', 'business_type', 'business_address', 'purok'],
        ],
        'Death Certificate' => [
            'slug' => 'death-certificate',
            'card_label' => 'Death Certificate',
            'icon' => 'death',
            'description' => 'Barangay certification and assistance for death certificate processing.',
            'purposes' => ['Death Registration', 'Burial Assistance', 'Insurance Claim', 'Legal Purpose', 'Other'],
            'fields' => ['purpose_type', 'deceased_name', 'relationship', 'date_of_death', 'place_of_death', 'purok'],
        ],
    ],
];
