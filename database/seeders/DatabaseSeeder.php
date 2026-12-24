<?php

namespace Database\Seeders;

use App\Models\Apartment;
use App\Models\ApartmentPhoto;
use App\Models\Booking;
use App\Models\Offer;
use App\Models\User;
use App\Models\VisitRequest;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@sakanak.test'],
            [
                'name' => 'Yehya Admin',
                'phone' => '01000000000',
                'password' => '12345',
                'role' => User::ROLE_ADMIN,
                'owner_status' => null,
            ]
        );

        $mohamed = User::updateOrCreate(
            ['email' => 'owner.mohamed@sakanak.test'],
            [
                'name' => 'Mohamed Abdel Rahman',
                'phone' => '0100 123 4567',
                'password' => '12345',
                'role' => User::ROLE_OWNER,
                'owner_status' => 'approved',
            ]
        );

        $nour = User::updateOrCreate(
            ['email' => 'owner.nour@sakanak.test'],
            [
                'name' => 'Nour Adel',
                'phone' => '0100 333 4455',
                'password' => '12345',
                'role' => User::ROLE_OWNER,
                'owner_status' => 'approved',
            ]
        );

        $tarek = User::updateOrCreate(
            ['email' => 'owner.tarek@sakanak.test'],
            [
                'name' => 'Tarek Fathy',
                'phone' => '0100 555 6677',
                'password' => '12345',
                'role' => User::ROLE_OWNER,
                'owner_status' => 'approved',
            ]
        );

        $sayed = User::updateOrCreate(
            ['email' => 'owner.sayed@sakanak.test'],
            [
                'name' => 'Sayed Hassan',
                'phone' => '0111 987 6543',
                'password' => '12345',
                'role' => User::ROLE_OWNER,
                'owner_status' => 'pending',
            ]
        );

        $hala = User::updateOrCreate(
            ['email' => 'owner.hala@sakanak.test'],
            [
                'name' => 'Hala Fouad',
                'phone' => '0122 555 1234',
                'password' => '12345',
                'role' => User::ROLE_OWNER,
                'owner_status' => 'pending',
            ]
        );

        $ahmed = User::updateOrCreate(
            ['email' => 'student@sakanak.test'],
            [
                'name' => 'Ahmed Mostafa',
                'phone' => '0111 111 1111',
                'password' => '12345',
                'role' => User::ROLE_STUDENT,
                'owner_status' => 'approved',
            ]
        );

        $mahmoud = User::updateOrCreate(
            ['email' => 'student.mahmoud@sakanak.test'],
            [
                'name' => 'Mahmoud Adel',
                'phone' => '0122 222 2222',
                'password' => '12345',
                'role' => User::ROLE_STUDENT,
                'owner_status' => 'approved',
            ]
        );

        $karim = User::updateOrCreate(
            ['email' => 'student.karim@sakanak.test'],
            [
                'name' => 'Karim Samir',
                'phone' => '0128 888 8888',
                'password' => '12345',
                'role' => User::ROLE_STUDENT,
                'owner_status' => 'approved',
            ]
        );

        $damaris = Apartment::updateOrCreate(
            ['title' => '3-Room Apt — Damaris, in front of Minia University'],
            [
                'owner_id' => $mohamed->id,
                'location' => 'Damaris · 120m',
                'details' => 'Damaris · Building 7 · 3rd Floor · 110 sqm',
                'rooms' => '3 Rooms',
                'category' => 'Youth',
                'university' => 'Minia University',
                'beds_label' => 'Available (2 beds)',
                'price_per_bed' => 1000,
                'triple_price' => 850,
                'double_price' => 1200,
                'inspection_date' => '2026-12-20',
                'status' => 'Available (2 beds)',
                'review_status' => Apartment::REVIEW_PUBLISHED,
                'paused' => false,
                'video_original_name' => 'damaris-3room-tour.mp4',
            ]
        );

        $zahraa = Apartment::updateOrCreate(
            ['title' => 'Double Room — New Minia Zahraa'],
            [
                'owner_id' => $mohamed->id,
                'location' => 'Zahraa · 40m',
                'details' => 'New Minia · Zahraa District · 2nd Floor · 45 sqm',
                'rooms' => '1 Room',
                'category' => 'Youth',
                'university' => 'Minia University',
                'beds_label' => 'Fully Booked',
                'price_per_bed' => 1100,
                'triple_price' => 1100,
                'double_price' => 1100,
                'inspection_date' => '2026-12-21',
                'status' => 'Fully Booked',
                'review_status' => Apartment::REVIEW_PUBLISHED,
                'paused' => false,
                'video_original_name' => 'zahraa-double-room.mp4',
            ]
        );

        $garden = Apartment::updateOrCreate(
            ['title' => 'Youth Apartment Ground Floor with Garden'],
            [
                'owner_id' => $nour->id,
                'location' => 'Damaris · 120m',
                'details' => 'Damaris · Building 7 · 3rd Floor · 110 sqm',
                'rooms' => '3 Rooms',
                'category' => 'Youth',
                'university' => 'Al-Ahly',
                'beds_label' => 'Youth · 2 beds available',
                'price_per_bed' => 1100,
                'triple_price' => 850,
                'double_price' => 1200,
                'inspection_date' => '2026-12-20',
                'status' => 'Available (2 beds)',
                'review_status' => Apartment::REVIEW_PUBLISHED,
                'paused' => false,
                'video_original_name' => 'damaris-garden-tour.mp4',
            ]
        );

        $studio = Apartment::updateOrCreate(
            ['title' => 'Furnished Girls Studio'],
            [
                'owner_id' => $tarek->id,
                'location' => 'Al-Ahly · 70m',
                'details' => 'Al-Ahly · Building 4 · 2nd Floor · 85 sqm',
                'rooms' => '1 Room',
                'category' => 'Girls',
                'university' => 'Al-Ahly',
                'beds_label' => 'Girls · 1 bed available',
                'price_per_bed' => 1850,
                'triple_price' => 1400,
                'double_price' => 1850,
                'inspection_date' => '2026-12-22',
                'status' => 'Available (2 beds)',
                'review_status' => Apartment::REVIEW_PUBLISHED,
                'paused' => false,
                'video_original_name' => 'girls-studio-walkthrough.mp4',
            ]
        );

        $northGate = Apartment::updateOrCreate(
            ['title' => 'Youth Apartment in front of North Gate'],
            [
                'owner_id' => $nour->id,
                'location' => 'Minia University · 30m',
                'details' => 'Minia University · North Gate · 3rd Floor · 115 sqm',
                'rooms' => '3 Rooms',
                'category' => 'Youth',
                'university' => 'Minia University',
                'beds_label' => 'Youth · 2 out of 5 beds available',
                'price_per_bed' => 850,
                'triple_price' => 850,
                'double_price' => 1200,
                'inspection_date' => '2026-12-25',
                'status' => 'Available (3 beds)',
                'review_status' => Apartment::REVIEW_PUBLISHED,
                'paused' => false,
                'video_original_name' => 'north-gate-apt-tour.mp4',
            ]
        );

        $this->seedPhotos($damaris, 'damaris', 3);
        $this->seedPhotos($zahraa, 'zahraa', 2);
        $this->seedPhotos($garden, 'garden', 3);
        $this->seedPhotos($studio, 'studio', 2);
        $this->seedPhotos($northGate, 'northgate', 3);

        Apartment::updateOrCreate(
            ['title' => 'Double Room — Zahraa (owner submission)'],
            [
                'owner_id' => $sayed->id,
                'location' => 'Zahraa · 40m',
                'details' => 'New Minia · Zahraa District · 1st Floor · 40 sqm',
                'rooms' => '1 Room',
                'category' => 'Youth',
                'university' => 'Minia University',
                'beds_label' => 'Pending Approval',
                'price_per_bed' => 1100,
                'triple_price' => 1100,
                'double_price' => 1100,
                'inspection_date' => '2026-12-23',
                'status' => 'Pending Approval',
                'review_status' => Apartment::REVIEW_PENDING,
                'paused' => false,
            ]
        );

        Apartment::updateOrCreate(
            ['title' => 'Studio — 7th District'],
            [
                'owner_id' => $hala->id,
                'location' => '7th District · 15m',
                'details' => '7th District · Near the market · Ground Floor · 35 sqm',
                'rooms' => '1 Room',
                'category' => 'Girls',
                'university' => 'Al-Ahly',
                'beds_label' => 'Pending Approval',
                'price_per_bed' => 1650,
                'triple_price' => 1650,
                'double_price' => 1650,
                'inspection_date' => '2026-12-24',
                'status' => 'Pending Approval',
                'review_status' => Apartment::REVIEW_REJECTED,
                'paused' => false,
            ]
        );

        VisitRequest::query()->delete();

        VisitRequest::create([
            'apartment_id' => $damaris->id,
            'student_id' => $ahmed->id,
            'student_name' => 'Ahmed M.',
            'bed_type' => 'Triple',
            'message' => 'Need bed from start of month',
            'visit_date' => '2026-12-20',
            'status' => 'pending',
        ]);

        VisitRequest::create([
            'apartment_id' => $damaris->id,
            'student_id' => $mahmoud->id,
            'student_name' => 'Mahmoud A.',
            'bed_type' => 'Triple',
            'message' => 'I am a computer science student',
            'visit_date' => '2026-12-21',
            'status' => 'pending',
        ]);

        VisitRequest::create([
            'apartment_id' => $zahraa->id,
            'student_id' => $karim->id,
            'student_name' => 'Karim S.',
            'bed_type' => 'Double',
            'message' => 'Waiting for your response',
            'visit_date' => '2026-12-22',
            'status' => 'pending',
        ]);

        Offer::query()->delete();

        Offer::create([
            'apartment_id' => $damaris->id,
            'student_id' => $ahmed->id,
            'owner_id' => $mohamed->id,
            'amount' => 900,
            'bed_type' => 'Triple',
            'message' => 'Need bed from start of month, can pay 3 months upfront.',
            'from_role' => 'student',
            'status' => Offer::PENDING,
        ]);

        Offer::create([
            'apartment_id' => $damaris->id,
            'student_id' => $karim->id,
            'owner_id' => $mohamed->id,
            'amount' => 950,
            'bed_type' => 'Triple',
            'message' => 'Is water included in the rent?',
            'from_role' => 'student',
            'status' => Offer::PENDING,
        ]);

        $firstOffer = Offer::create([
            'apartment_id' => $zahraa->id,
            'student_id' => $mahmoud->id,
            'owner_id' => $mohamed->id,
            'amount' => 1000,
            'bed_type' => 'Double',
            'message' => 'I can move in next week.',
            'from_role' => 'student',
            'status' => Offer::COUNTERED,
        ]);

        Offer::create([
            'apartment_id' => $zahraa->id,
            'student_id' => $mahmoud->id,
            'owner_id' => $mohamed->id,
            'parent_id' => $firstOffer->id,
            'amount' => 1050,
            'bed_type' => 'Double',
            'message' => '1050 EGP is my best price, water and internet included.',
            'from_role' => 'owner',
            'status' => Offer::PENDING,
        ]);

        Booking::query()->delete();

        $bookings = [
            ['BK-01', $damaris, '3-Room Apt — Damaris', 'Ahmed Mostafa', 1000, 'Completed'],
            ['BK-02', $zahraa, 'Double Room — Zahraa', 'Karim Samir', 1100, 'Awaiting Signature'],
            ['BK-03', $studio, 'Furnished Girls Studio', 'Mahmoud Adel', 1850, 'Completed'],
            ['BK-04', $northGate, 'Youth Apartment in front of North Gate', 'Ahmed Mostafa', 850, 'Completed'],
            ['BK-05', $garden, 'Youth Apartment Ground Floor with Garden', 'Karim Samir', 1100, 'Awaiting Signature'],
            ['BK-06', $zahraa, 'Double Room — Zahraa', 'Mahmoud Adel', 1100, 'Completed'],
            ['BK-07', $damaris, '3-Room Apt — Damaris', 'Karim Samir', 1000, 'Completed'],
        ];

        foreach ($bookings as [$code, $apartment, $product, $studentName, $amount, $status]) {
            Booking::create([
                'code' => $code,
                'apartment_id' => $apartment->id,
                'product' => $product,
                'student_name' => $studentName,
                'amount' => $amount,
                'commission' => round($amount * Booking::COMMISSION_RATE, 2),
                'status' => $status,
            ]);
        }

        $this->command?->info('Seeded Sakanak demo data. Admin login: admin@sakanak.test / 12345');
    }

    /**
     * Copy the bundled demo photos onto the uploads disk for one apartment.
     */
    private function seedPhotos(Apartment $apartment, string $slug, int $count): void
    {
        $disk = Storage::disk('uploads');

        $disk->deleteDirectory('photos/'.$apartment->id);
        $apartment->photos()->delete();

        for ($i = 1; $i <= $count; $i++) {
            $source = database_path('seeders/photos/'.$slug.'-'.$i.'.jpg');

            if (! is_file($source)) {
                continue;
            }

            $target = 'photos/'.$apartment->id.'/'.$slug.'-'.$i.'.jpg';
            $disk->put($target, file_get_contents($source));

            ApartmentPhoto::create([
                'apartment_id' => $apartment->id,
                'path' => $target,
                'position' => $i - 1,
            ]);
        }
    }
}
