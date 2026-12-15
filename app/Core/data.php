<?php
declare(strict_types=1);

/** Indian states and union territories, for the State dropdowns. */
function indian_states(): array
{
    return [
        'Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh', 'Goa', 'Gujarat', 'Haryana',
        'Himachal Pradesh', 'Jharkhand', 'Karnataka', 'Kerala', 'Madhya Pradesh', 'Maharashtra', 'Manipur',
        'Meghalaya', 'Mizoram', 'Nagaland', 'Odisha', 'Punjab', 'Rajasthan', 'Sikkim', 'Tamil Nadu', 'Telangana',
        'Tripura', 'Uttar Pradesh', 'Uttarakhand', 'West Bengal',
        'Andaman and Nicobar Islands', 'Chandigarh', 'Dadra and Nagar Haveli and Daman and Diu', 'Delhi',
        'Jammu and Kashmir', 'Ladakh', 'Lakshadweep', 'Puducherry',
    ];
}

function week_days(): array
{
    return ['mon' => 'Mon', 'tue' => 'Tue', 'wed' => 'Wed', 'thu' => 'Thu', 'fri' => 'Fri', 'sat' => 'Sat', 'sun' => 'Sun'];
}

/** Social networks shown on cards: field => [label, icon]. */
function social_fields(): array
{
    return [
        'facebook'  => ['Facebook', 'facebook'],
        'instagram' => ['Instagram', 'instagram'],
        'linkedin'  => ['LinkedIn', 'linkedin'],
        'youtube'   => ['YouTube', 'youtube'],
        'x_url'     => ['X', 'x-logo'],
    ];
}
