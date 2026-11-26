<?php

return [
    'admin' => ['*'],

    'doctor' => [
        'patients.read',
        'treatments.create',
        'treatments.update',
        'appointments.read',
        'appointments.create',
        'appointments.update',
        'appointments.delete',
        'bed_admissions.create',
        'bed_admissions.update',
        'staff.read',
        'staff.update',
        'staff_schedules.read',
        'combined_treatments.read',
    ],

    'nurse' => [
        'patients.read',
        'doctors.read',
        'appointments.read',
        'bed_admissions.read',
        'bed_admissions.create',
        'bed_admissions.update',
        'hospital_beds.read',
        'hospital_beds.update',
        'treatments.read',
        'treatment_categories.read',
        'staff.read',
        'staff.update',
        'staff_schedules.read',
        'staff_schedules.update',
        'combined_treatments.read',
    ],

    'receptionist' => [
        'billing.read',
        'billing.create',
        'billing.update',
        'patients.read',
        'patients.create',
        'patients.update',
        'appointments.read',
        'appointments.create',
        'appointments.update',
        'staff.read',
        'staff.update',
        'staff_schedules.read',
    ],
];
