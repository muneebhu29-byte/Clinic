<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Service;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // [naam, shoba, fee, visiting?]
        // Fee aur share clinic se confirm karke admin screen se set hongi.
        $doctors = [
            ['Dr. Hafiz Ehsan Qadeer', 'General Physician / Ultrasound', 400, false],
            ['Dr. Sania Mudassar', 'Eye Specialist', null, false],
            ['Dr. Haseeb Ahmad', 'Neurosurgeon', null, true],
            ['Dr. Danish Ahmad', 'Orthopedic', null, true],
            ['Dr. Muhammad Hassan Iqtadar', 'Orthopedic', null, true],
            ['Prof. Dr. Tauseef Anwar', 'Medicine, Echo, Doppler, Endoscopy', null, true],
            ['Dr. Saima Hanif', 'Gynecologist', null, true],
            ['Dr. Afshan Saeed', 'Gynecologist', null, true],
            ['Dr. Asifa Ahmad', 'General Surgeon', null, true],
            ['Dr. Fasiha Ali', 'Consultant Surgeon', null, true],
            ['Maryam Fatima', 'Dietitian', null, true],
            ['Dr. Farhana Kanwal Paracha', 'Physiotherapist', null, false],
        ];

        foreach ($doctors as [$name, $specialty, $fee, $visiting]) {
            Doctor::firstOrCreate(
                ['name' => $name],
                ['specialty' => $specialty, 'fee' => $fee, 'is_visiting' => $visiting]
            );
        }

        // Price khali hai: admin baad mein set karega
        $services = [
            ['Drip', 'emergency', null],
            ['Injection', 'emergency', null],
            ['Dressing / Patti', 'emergency', null],
            ['Ultrasound Abdomen', 'ultrasound', "Findings:\n\nImpression:\n"],
            ['Ultrasound Obstetric', 'ultrasound', "Findings:\n\nImpression:\n"],
            ['CBC', 'lab', "Haemoglobin:\nTLC:\nPlatelets:\n"],
            ['Blood Sugar', 'lab', "Result:\n"],
        ];

        foreach ($services as [$name, $category, $template]) {
            Service::firstOrCreate(
                ['name' => $name],
                ['category' => $category, 'template' => $template]
            );
        }
    }
}