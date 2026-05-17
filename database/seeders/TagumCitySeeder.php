<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\CalendarTask;
use App\Models\Message;
use App\Models\Report;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use App\Models\WorkerApproval;
use App\Models\WorkerProfile;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TagumCitySeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $cats  = ServiceCategory::pluck('id', 'name');

        $clients  = $this->seedClients();
        $workers  = $this->seedWorkers($admin, $cats);
        $this->seedServices($workers, $cats, $admin);
        $bookings = $this->seedBookings($clients, $workers);
        $this->seedReviews($bookings);
        $this->seedMessages($clients, $workers);
        $this->seedReports($clients, $workers);
        $this->seedCalendarTasks($workers, $bookings);
        $this->updateRatings($workers);
    }

    /* ── Clients ──────────────────────────────────────────────────────────── */
    private function seedClients(): array
    {
        $data = [
            ['name' => 'Ana Marie Santos',    'email' => 'ana.santos@gmail.com'],
            ['name' => 'Renz Dela Cruz',      'email' => 'renz.delacruz@gmail.com'],
            ['name' => 'Marisol Fuentes',     'email' => 'marisol.fuentes@yahoo.com'],
            ['name' => 'Bongbong Pascual',    'email' => 'bong.pascual@gmail.com'],
            ['name' => 'Jenny Gamalinda',     'email' => 'jenny.gamalinda@gmail.com'],
            ['name' => 'Rommel Bautista',     'email' => 'rommel.bautista@gmail.com'],
            ['name' => 'Lovely Salangsang',   'email' => 'lovely.salangsang@gmail.com'],
            ['name' => 'Teresita Galvez',     'email' => 'tess.galvez@gmail.com'],
            ['name' => 'Andrei Macasaet',     'email' => 'andrei.macasaet@gmail.com'],
            ['name' => 'Reina Quisumbing',    'email' => 'reina.quisumbing@yahoo.com'],
            ['name' => 'Noel Amponin',        'email' => 'noel.amponin@gmail.com'],
            ['name' => 'Clarisse Tabada',     'email' => 'clarisse.tabada@gmail.com'],
            ['name' => 'Marvin Cabrales',     'email' => 'marvin.cabrales@gmail.com'],
            ['name' => 'Shaina Tulabot',      'email' => 'shaina.tulabot@gmail.com'],
            ['name' => 'Natividad Cruz',      'email' => 'naty.cruz@gmail.com'],
        ];

        $clients = [];
        foreach ($data as $d) {
            $clients[] = User::firstOrCreate(
                ['email' => $d['email']],
                [
                    'name'     => $d['name'],
                    'password' => Hash::make('client123'),
                    'role'     => 'client',
                    'status'   => 'active',
                ]
            );
        }
        return $clients;
    }

    /* ── Workers ──────────────────────────────────────────────────────────── */
    private function seedWorkers(?User $admin, $cats): array
    {
        $data = [
            [
                'name'    => 'Rodrigo Macaraeg',
                'email'   => 'dodoy.macaraeg@gmail.com',
                'address' => 'Brgy. Magugpo Poblacion, Tagum City',
                'phone'   => '09171234001',
                'bio'     => 'Tubero na may 12 taong karanasan dito sa Tagum City. Espesyalista sa pipe repair, gripo replacement, toilet installation, at drainage problems. Mabilis at matibay ang trabaho.',
                'cat'     => 'Repairs',
                'years'   => 12,
            ],
            [
                'name'    => 'Marlon Castor',
                'email'   => 'marlon.castor@gmail.com',
                'address' => 'Brgy. Visayan Village, Tagum City',
                'phone'   => '09181234002',
                'bio'     => 'Licensed electrician na may 8 taong karanasan sa wiring, installation, at electrical troubleshooting. Lahat ng trabaho ay ayon sa safety standards.',
                'cat'     => 'Electrical & Tech',
                'years'   => 8,
            ],
            [
                'name'    => 'Lito Baguio',
                'email'   => 'lito.baguio@gmail.com',
                'address' => 'Brgy. Mankilam, Tagum City',
                'phone'   => '09201234003',
                'bio'     => 'Certified aircon technician na may 10 taong karanasan. Espesyalista sa aircon general cleaning, refrigerant refill, at installation. May sariling complete equipment.',
                'cat'     => 'Aircon Services',
                'years'   => 10,
            ],
            [
                'name'    => 'Jessie Gabutero',
                'email'   => 'jessie.gabutero@gmail.com',
                'address' => 'Brgy. Nueva Fuerza, Tagum City',
                'phone'   => '09161234004',
                'bio'     => 'Bihasang welder na may higit sa 15 taon ng karanasan. Kaya ko ang lahat mula sa gates, fences, grills, hanggang sa custom metal fabrication para sa bahay at negosyo.',
                'cat'     => 'Repairs',
                'years'   => 15,
            ],
            [
                'name'    => 'Nene Dacullo',
                'email'   => 'nene.dacullo@gmail.com',
                'address' => 'Brgy. San Agustin, Tagum City',
                'phone'   => '09091234005',
                'bio'     => 'Deep cleaning specialist na may sariling trained team. Garantisadong malinis ang inyong tahanan — sala, kwarto, banyo, at kusina. May dalang sariling cleaning materials.',
                'cat'     => 'Home Services',
                'years'   => 7,
            ],
            [
                'name'    => 'Gina Palomares',
                'email'   => 'gina.palomares@gmail.com',
                'address' => 'Brgy. Apokon, Tagum City',
                'phone'   => '09151234006',
                'bio'     => 'Maaasahang house cleaner at labandera. 6 na taon ng karanasan sa bahay-bahay na linis at laundry service sa Tagum. Mabilis, maingat, at palaging nasa oras.',
                'cat'     => 'Home Services',
                'years'   => 6,
            ],
            [
                'name'    => 'Benedicto Canabal',
                'email'   => 'ben.canabal@gmail.com',
                'address' => 'Brgy. Cuambogan, Tagum City',
                'phone'   => '09271234007',
                'bio'     => 'Experienced motorcycle mechanic bihasa sa lahat ng brand. Tune-up, oil change, gulong, brake, at engine repair. May sariling talyer sa Cuambogan, Tagum City.',
                'cat'     => 'Motorcycle Repair',
                'years'   => 9,
            ],
            [
                'name'    => 'Arnel Quilang',
                'email'   => 'arnel.quilang@gmail.com',
                'address' => 'Brgy. Magugpo East, Tagum City',
                'phone'   => '09231234008',
                'bio'     => 'Tech installer na espesyalista sa CCTV, Piso WiFi, at gadget repair. Makapag-setup ng home security at internet connection para sa inyong bahay o negosyo.',
                'cat'     => 'Electrical & Tech',
                'years'   => 5,
            ],
            [
                'name'    => 'Criselda Tarrosa',
                'email'   => 'criselda.tarrosa@gmail.com',
                'address' => 'Brgy. La Filipina, Tagum City',
                'phone'   => '09171234009',
                'bio'     => 'Caterer at event coordinator para sa handaan, kaarawan, kasal, at corporate events. Masarap na pagkain at maayos na serbisyo ang aming garantiya. 12 taon ng karanasan.',
                'cat'     => 'Food & Events',
                'years'   => 12,
            ],
            [
                'name'    => 'Edgar Pagaparan',
                'email'   => 'edgar.pagaparan@gmail.com',
                'address' => 'Brgy. Magugpo North, Tagum City',
                'phone'   => '09101234010',
                'bio'     => 'Karpintero na may 20 taon ng karanasan sa furniture repair, custom cabinet, shelves, at bahay na konstraksyon. Maayos, matibay, at sa tamang presyo.',
                'cat'     => 'Repairs',
                'years'   => 20,
            ],
            [
                'name'    => 'Jun Maguad',
                'email'   => 'jun.maguad@gmail.com',
                'address' => 'Brgy. Visayan Village, Tagum City',
                'phone'   => '09221234011',
                'bio'     => 'Roofing contractor na espesyalista sa yero, GI sheet, at bubong repair. Pagsasayos ng nag-tagtas na bubong at bagong roofing project. Libre ang estimate.',
                'cat'     => 'Repairs',
                'years'   => 11,
            ],
            [
                'name'    => 'Maria Viloria',
                'email'   => 'maria.viloria@gmail.com',
                'address' => 'Brgy. Mankilam, Tagum City',
                'phone'   => '09191234012',
                'bio'     => 'Painter na may sariling team para sa interior at exterior painting ng bahay at negosyo. Kasama ang primer, putty, at dalawang coat na pintura. Maayos at mabilis.',
                'cat'     => 'Painting',
                'years'   => 8,
            ],
            [
                'name'    => 'Freddie Tabacon',
                'email'   => 'freddie.tabacon@gmail.com',
                'address' => 'Brgy. Cuambogan, Tagum City',
                'phone'   => '09141234013',
                'bio'     => 'Gardener at landscaper na may 7 taon ng karanasan. Lawn mowing, plant care, tree trimming, at garden design. May sariling kagamitan at available weekdays at weekends.',
                'cat'     => 'Gardening',
                'years'   => 7,
            ],
            [
                'name'    => 'Rhoda Sajulga',
                'email'   => 'rhoda.sajulga@gmail.com',
                'address' => 'Brgy. San Agustin, Tagum City',
                'phone'   => '09301234014',
                'bio'     => 'Home service beauty specialist na may 8 taon ng karanasan. Nag-aabot ng haircut, hair color, facial, manicure, at pedicure sa inyong sariling tahanan. Malinis at propesyonal.',
                'cat'     => 'Personal Care',
                'years'   => 8,
            ],
            [
                'name'    => 'Danilo Estrada',
                'email'   => 'danilo.estrada@gmail.com',
                'address' => 'Brgy. Apokon, Tagum City',
                'phone'   => '09251234015',
                'bio'     => 'Lipat bahay at hauling services na may angkop na sasakyan para sa lahat ng laki ng gamit. Maaasahan, maingat, at available 7 days a week sa buong Tagum City.',
                'cat'     => 'Transportation',
                'years'   => 5,
            ],
        ];

        $ratings = [4.8, 4.6, 4.9, 4.5, 4.7, 4.4, 4.6, 4.8, 4.9, 4.5, 4.3, 4.6, 4.7, 4.8, 4.5];
        $reviews  = [27, 19, 34, 14, 22, 18, 31, 16, 28, 12, 9, 15, 11, 20, 23];

        $workers = [];
        foreach ($data as $i => $d) {
            $catId = $cats[$d['cat']] ?? $cats->first();

            $user = User::firstOrCreate(
                ['email' => $d['email']],
                [
                    'name'     => $d['name'],
                    'password' => Hash::make('worker123'),
                    'role'     => 'worker',
                    'status'   => 'active',
                ]
            );

            WorkerProfile::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'category_id'        => $catId,
                    'bio'                => $d['bio'],
                    'address'            => $d['address'],
                    'city'               => 'Tagum City',
                    'phone'              => $d['phone'],
                    'years_of_experience' => $d['years'],
                    'id_verified'        => true,
                    'average_rating'     => $ratings[$i],
                    'total_reviews'      => $reviews[$i],
                ]
            );

            if ($admin) {
                WorkerApproval::firstOrCreate(
                    ['worker_id' => $user->id],
                    [
                        'admin_id'    => $admin->id,
                        'status'      => 'approved',
                        'reviewed_at' => Carbon::now()->subDays(rand(30, 120)),
                    ]
                );
            }

            $workers[] = $user;
        }

        // ── Pending worker 1 (plumbing apprentice) ──────────────────────────
        $pending = User::firstOrCreate(
            ['email' => 'carlos.omalin@gmail.com'],
            [
                'name'     => 'Carlos Omalin',
                'password' => Hash::make('worker123'),
                'role'     => 'worker',
                'status'   => 'pending',
            ]
        );
        WorkerProfile::firstOrCreate(
            ['user_id' => $pending->id],
            [
                'bio'                => 'Baguhan na plumber na naghahanap ng unang kliyente sa Tagum City. May 2 taon ng karanasan bilang helper. Mag-aapply ng lisensya ngayong taon.',
                'city'               => 'Tagum City',
                'phone'              => '09171234099',
                'address'            => 'Brgy. Cuambogan, Tagum City',
                'years_of_experience' => 2,
                'id_verified'        => false,
            ]
        );
        WorkerApproval::firstOrCreate(['worker_id' => $pending->id], ['status' => 'pending']);

        // ── Pending worker 2 (caterer) ──────────────────────────────────────
        $pending2 = User::firstOrCreate(
            ['email' => 'sally.mendoza@gmail.com'],
            [
                'name'     => 'Sally Mendoza',
                'password' => Hash::make('worker123'),
                'role'     => 'worker',
                'status'   => 'pending',
            ]
        );
        WorkerProfile::firstOrCreate(
            ['user_id' => $pending2->id],
            [
                'bio'                => 'Caterer na gustong mag-offer ng affordable na catering sa Tagum at mga karatig na lugar. Specialidad: Filipino dishes at lechon.',
                'city'               => 'Tagum City',
                'phone'              => '09171234098',
                'address'            => 'Brgy. Magugpo Poblacion, Tagum City',
                'years_of_experience' => 4,
                'id_verified'        => false,
            ]
        );
        WorkerApproval::firstOrCreate(['worker_id' => $pending2->id], ['status' => 'pending']);

        // ── Warned worker (2 strikes, still active) ────────────────────────
        $warned = User::firstOrCreate(
            ['email' => 'pedrito.banogan@gmail.com'],
            [
                'name'            => 'Pedrito Banogan',
                'password'        => Hash::make('worker123'),
                'role'            => 'worker',
                'status'          => 'active',
                'warning_count'   => 2,
                'moderation_note' => 'Dalawang beses na nakatanggap ng reklamo mula sa mga kliyente tungkol sa hindi pagiging nasa oras at hindi kumpletong trabaho. Binabantayan ng admin.',
            ]
        );
        WorkerProfile::firstOrCreate(
            ['user_id' => $warned->id],
            [
                'bio'                => 'Welder at metalwork specialist. Kasalukuyang may aktibong babala mula sa platform.',
                'city'               => 'Tagum City',
                'phone'              => '09171234097',
                'address'            => 'Brgy. Nueva Fuerza, Tagum City',
                'years_of_experience' => 3,
                'id_verified'        => true,
                'average_rating'     => 3.2,
                'total_reviews'      => 5,
            ]
        );
        if ($admin) {
            WorkerApproval::firstOrCreate(
                ['worker_id' => $warned->id],
                ['admin_id' => $admin->id, 'status' => 'approved', 'reviewed_at' => Carbon::now()->subDays(60)]
            );
        }

        // ── Suspended worker (fraud, 14-day ban) ────────────────────────────
        $suspended = User::firstOrCreate(
            ['email' => 'dino.tagal@gmail.com'],
            [
                'name'              => 'Dino Tagal',
                'password'          => Hash::make('worker123'),
                'role'              => 'worker',
                'status'            => 'suspended',
                'warning_count'     => 3,
                'suspended_until'   => Carbon::now()->addDays(14),
                'ban_reason'        => 'Fraud — humingi ng cash payment sa labas ng platform at inabandona ang trabaho bago matapos. Ikatlong paglabag.',
                'moderation_note'   => 'Suspended for 14 days (until ' . Carbon::now()->addDays(14)->format('M j, Y') . '). Mag-rereview ang admin bago i-lift ang suspension.',
                'messaging_muted'   => true,
                'booking_restricted' => true,
            ]
        );
        WorkerProfile::firstOrCreate(
            ['user_id' => $suspended->id],
            [
                'bio'                => 'Electrical worker. Account kasalukuyang naka-suspend dahil sa paulit-ulit na paglabag ng platform rules.',
                'city'               => 'Tagum City',
                'phone'              => '09171234096',
                'address'            => 'Brgy. Visayan Village, Tagum City',
                'years_of_experience' => 4,
                'id_verified'        => true,
                'average_rating'     => 2.8,
                'total_reviews'      => 8,
            ]
        );
        if ($admin) {
            WorkerApproval::firstOrCreate(
                ['worker_id' => $suspended->id],
                ['admin_id' => $admin->id, 'status' => 'approved', 'reviewed_at' => Carbon::now()->subDays(90)]
            );
        }

        return $workers;
    }

    /* ── Services ─────────────────────────────────────────────────────────── */
    private function seedServices(array $workers, $cats, ?User $admin): array
    {
        $now = Carbon::now();

        // [workerIdx => [service definitions]]
        $map = [
            0 => [
                ['title' => 'Tubero / Plumbing Repair',      'cat' => 'Repairs',           'desc' => 'Ayos ng leaking pipes, congested drainage, at iba pang plumbing issues. Available anytime sa Tagum City.', 'price' => 350, 'type' => 'hourly'],
                ['title' => 'Palit Gripo at Toilet Bowl',    'cat' => 'Repairs',           'desc' => 'Installation ng bagong gripo, showerhead, o toilet bowl kasama na ang labor at basic materials.', 'price' => 550, 'type' => 'fixed'],
            ],
            1 => [
                ['title' => 'Electrical Wiring & Repair',    'cat' => 'Electrical & Tech', 'desc' => 'Ayos ng defective wiring, flickering lights, at electrical troubleshooting sa bahay o opisina.', 'price' => 400, 'type' => 'hourly'],
                ['title' => 'Palit ng Outlet, Switch & Breaker', 'cat' => 'Electrical & Tech', 'desc' => 'Replacement ng mga sira na electrical components. Ligtas, ayon sa code, at may warranty.', 'price' => 250, 'type' => 'fixed'],
                ['title' => 'Panel Board Installation',      'cat' => 'Electrical & Tech', 'desc' => 'Bagong panel board setup para sa bahay o negosyo. Licensed electrician, may Certificate of Completion.', 'price' => 2500, 'type' => 'fixed'],
            ],
            2 => [
                ['title' => 'Aircon General Cleaning',       'cat' => 'Aircon Services',   'desc' => 'Kompletong paghuhugas ng filter, coil, at housing. Gamit ang pressure washer at sariling cleaning solution.', 'price' => 600, 'type' => 'fixed'],
                ['title' => 'Aircon Refrigerant Refill',     'cat' => 'Aircon Services',   'desc' => 'Diagnosis at pagdaragdag ng freon. May check ng compressor, fan motor, at mga electrical parts.', 'price' => 1200, 'type' => 'fixed'],
                ['title' => 'Aircon Installation',           'cat' => 'Aircon Services',   'desc' => 'Window o split-type aircon installation. Kasama ang bracket, piping hanggang 3 meters, at testing.', 'price' => 2000, 'type' => 'fixed'],
            ],
            3 => [
                ['title' => 'Welding Services',              'cat' => 'Repairs',           'desc' => 'General welding para sa gates, fences, grills, at iba pang metal fabrication work.', 'price' => 500, 'type' => 'hourly'],
                ['title' => 'Hollow Block Fence Repair',     'cat' => 'Repairs',           'desc' => 'Pagsasayos ng basag o gumuho na hollow block fence. May materials kung kailangan.', 'price' => 900, 'type' => 'fixed'],
            ],
            4 => [
                ['title' => 'Deep Cleaning (Buong Bahay)',   'cat' => 'Home Services',     'desc' => 'Kompletong linis ng buong bahay — sala, kwarto, banyo, at kusina. May dalang cleaning materials.', 'price' => 1500, 'type' => 'fixed'],
                ['title' => 'Banyo at Kusina Deep Clean',    'cat' => 'Home Services',     'desc' => 'Malalim na paglilinis ng banyo at kusina. Pagtanggal ng amag, water stain, at grease build-up.', 'price' => 800, 'type' => 'fixed'],
            ],
            5 => [
                ['title' => 'Regular House Cleaning',        'cat' => 'Home Services',     'desc' => 'Linggu-linggo o buwanang linis ng bahay. May mop, broom, at basic cleaning supplies.', 'price' => 700, 'type' => 'fixed'],
                ['title' => 'Laundry at Pag-iistrika',       'cat' => 'Home Services',     'desc' => 'Paglalaba at pag-iistrika ng mga damit. Maayos, maingat, at nakabalik sa itinakdang araw.', 'price' => 150, 'type' => 'hourly'],
            ],
            6 => [
                ['title' => 'Motorsiklo Tune-up & Check-up', 'cat' => 'Motorcycle Repair', 'desc' => 'Complete tune-up ng motorsiklo. Kasama ang spark plug, carburetor clean, at brake check. Lahat ng brand.', 'price' => 350, 'type' => 'fixed'],
                ['title' => 'Oil Change at Filter Replacement', 'cat' => 'Motorcycle Repair', 'desc' => 'Pagpapalit ng engine oil at oil filter. May sariling quality oil available o pwede ring dalhin ng kliyente.', 'price' => 200, 'type' => 'fixed'],
                ['title' => 'Gulong at Brake Repair',        'cat' => 'Motorcycle Repair', 'desc' => 'Palit ng flat tire, brake pads, brake shoes, at cable. Lahat ng brand ng motorsiklo ay accepted.', 'price' => 300, 'type' => 'hourly'],
            ],
            7 => [
                ['title' => 'CCTV Camera Installation',      'cat' => 'Electrical & Tech', 'desc' => 'Home o business CCTV setup. 2 hanggang 8 cameras. Libre ang configuration at remote viewing setup.', 'price' => 2500, 'type' => 'fixed'],
                ['title' => 'Piso WiFi Installation',        'cat' => 'Electrical & Tech', 'desc' => 'Complete Piso WiFi setup para sa negosyo. Kasama ang router, coin slot, cabling, at full configuration.', 'price' => 3500, 'type' => 'fixed'],
                ['title' => 'Cellphone at Gadget Repair',    'cat' => 'Electrical & Tech', 'desc' => 'Screen replacement, battery change, charging port repair, at iba pang phone at tablet issues.', 'price' => 200, 'type' => 'hourly'],
            ],
            8 => [
                ['title' => 'Catering Services (Handaan)',   'cat' => 'Food & Events',     'desc' => 'Masarap na lutuin para sa kaarawan, kasal, debut, at iba pang okasyon. Minimum 30 persons. Menu negotiable.', 'price' => 350, 'type' => 'fixed'],
                ['title' => 'Sound System & Karaoke Setup',  'cat' => 'Food & Events',     'desc' => 'Rental ng complete sound system at karaoke machine para sa events. Kasama ang operator at setup.', 'price' => 2500, 'type' => 'fixed'],
            ],
            9 => [
                ['title' => 'Furniture Repair & Restoration', 'cat' => 'Repairs',          'desc' => 'Pagsasayos ng sirang mesa, upuan, cabinet, o anumang kasangkapan sa bahay. Kaya ring mag-stain at mag-varnish.', 'price' => 400, 'type' => 'hourly'],
                ['title' => 'Custom Shelves at Cabinet',     'cat' => 'Repairs',           'desc' => 'Paggawa ng custom na shelves, aparador, o display cabinet ayon sa sukat at estilo ng inyong gusto.', 'price' => 2000, 'type' => 'fixed'],
            ],
            10 => [
                ['title' => 'Roofing Repair (Yero & Bubong)', 'cat' => 'Repairs',          'desc' => 'Pagsasayos ng nagtagtas na bubong. Replacement ng mga sirang yero, fastener, at flashing.', 'price' => 800, 'type' => 'fixed'],
                ['title' => 'Bagong Roofing Installation',   'cat' => 'Repairs',           'desc' => 'Kompletong bagong roofing project. Lahat ng materyales ay kasama. May libre na site inspection.', 'price' => 1200, 'type' => 'hourly'],
            ],
            11 => [
                ['title' => 'Interior House Repainting',     'cat' => 'Painting',          'desc' => 'Pagpipinta ng loob ng bahay. Kasama ang surface preparation, primer, putty, at 2 coat na pintura.', 'price' => 2000, 'type' => 'fixed'],
                ['title' => 'Exterior Painting',             'cat' => 'Painting',          'desc' => 'Labas na pagpipinta ng bahay gamit ang weather-resistant na pintura para matibay sa ulan at araw.', 'price' => 2500, 'type' => 'fixed'],
                ['title' => 'Sari-sari Store Repainting',    'cat' => 'Painting',          'desc' => 'Muling pagpipinta ng sari-sari store, signage painting, at touch-up works. Abot-kayang presyo.', 'price' => 1500, 'type' => 'fixed'],
            ],
            12 => [
                ['title' => 'Lawn Mowing & Pag-aayos ng Bakuran', 'cat' => 'Gardening',   'desc' => 'Regular na paggugupit ng damo at paglilinis ng hardin. May sariling lawn mower at blower.', 'price' => 500, 'type' => 'fixed'],
                ['title' => 'Tree Trimming at Pruning',      'cat' => 'Gardening',         'desc' => 'Paggugupit at pagtabas ng puno, bushes, at malalaking halaman. Maingat at ligtas ang pamamaraan.', 'price' => 800, 'type' => 'fixed'],
            ],
            13 => [
                ['title' => 'Home Service Haircut',          'cat' => 'Personal Care',     'desc' => 'Haircut delivered sa inyong tahanan para sa lalaki, babae, at bata. Lahat ng estilo accepted.', 'price' => 200, 'type' => 'fixed'],
                ['title' => 'Hair Color & Treatment',        'cat' => 'Personal Care',     'desc' => 'Hair coloring, highlights, balayage, at deep conditioning treatment. May sariling complete tools at products.', 'price' => 800, 'type' => 'fixed'],
                ['title' => 'Manicure at Pedicure',          'cat' => 'Personal Care',     'desc' => 'Complete manicure at pedicure sa inyong tahanan. May nail art kung gusto. Malinis at sterilized tools.', 'price' => 350, 'type' => 'fixed'],
            ],
            14 => [
                ['title' => 'Lipat Bahay Assistance',        'cat' => 'Transportation',    'desc' => 'Tulong sa paglipat ng bahay kasama ang sasakyan. Maingat sa lahat ng gamit. Available weekends.', 'price' => 500, 'type' => 'hourly'],
                ['title' => 'Hauling at Delivery Service',   'cat' => 'Transportation',    'desc' => 'Paghahatid ng mabibigat na bagay, appliance, o malaking bilhin sa loob ng Tagum City.', 'price' => 350, 'type' => 'hourly'],
            ],
        ];

        $allServices = [];
        foreach ($map as $workerIdx => $serviceList) {
            if (!isset($workers[$workerIdx])) continue;
            foreach ($serviceList as $sd) {
                $catId = $cats[$sd['cat']] ?? null;
                if (!$catId) continue;

                $svc = Service::firstOrCreate(
                    ['worker_id' => $workers[$workerIdx]->id, 'title' => $sd['title']],
                    [
                        'category_id'  => $catId,
                        'description'  => $sd['desc'],
                        'price'        => $sd['price'],
                        'price_type'   => $sd['type'],
                        'is_available' => true,
                        'status'       => 'approved',
                        'approved_by'  => $admin?->id,
                        'approved_at'  => $now->copy()->subDays(rand(20, 90)),
                    ]
                );
                $allServices[] = $svc;
            }
        }

        // ── Pending listings (for admin moderation demo) ────────────────────
        $pendingListings = [
            [
                'workerIdx' => 7,  // Arnel Quilang
                'title'     => 'Internet Line Assistance (PLDT/Globe)',
                'cat'       => 'Electrical & Tech',
                'desc'      => 'Tulong sa pag-apply, pag-follow up, at troubleshooting ng home internet subscription. Libreng consultation.',
                'price'     => 300,
                'type'      => 'fixed',
            ],
            [
                'workerIdx' => 4,  // Nene Dacullo
                'title'     => 'Post-Construction Cleaning',
                'cat'       => 'Home Services',
                'desc'      => 'Espesyal na linis pagkatapos ng renovation o bagong konstraksyon. Pagtanggal ng grout, paint drips, at debris.',
                'price'     => 2500,
                'type'      => 'fixed',
            ],
            [
                'workerIdx' => 12, // Freddie Tabacon
                'title'     => 'Garden Design at Landscaping',
                'cat'       => 'Gardening',
                'desc'      => 'Custom garden layout at planting para sa inyong bakuran. May libreng site visit at quotation.',
                'price'     => 1500,
                'type'      => 'fixed',
            ],
        ];

        foreach ($pendingListings as $pl) {
            if (!isset($workers[$pl['workerIdx']])) continue;
            $catId = $cats[$pl['cat']] ?? null;
            if (!$catId) continue;

            $svc = Service::firstOrCreate(
                ['worker_id' => $workers[$pl['workerIdx']]->id, 'title' => $pl['title']],
                [
                    'category_id'  => $catId,
                    'description'  => $pl['desc'],
                    'price'        => $pl['price'],
                    'price_type'   => $pl['type'],
                    'is_available' => true,
                    'status'       => 'pending',
                ]
            );
            $allServices[] = $svc;
        }

        return $allServices;
    }

    /* ── Bookings ─────────────────────────────────────────────────────────── */
    private function seedBookings(array $clients, array $workers): array
    {
        $barangays = [
            'Brgy. Magugpo Poblacion', 'Brgy. Magugpo North', 'Brgy. Magugpo East',
            'Brgy. Visayan Village', 'Brgy. San Agustin', 'Brgy. Mankilam',
            'Brgy. Nueva Fuerza', 'Brgy. Apokon', 'Brgy. Cuambogan', 'Brgy. La Filipina',
        ];

        // [clientIdx, workerIdx, serviceTitle, status, daysAgo (0 = future)]
        $bookingDefs = [
            // ── CLIENT 0: Ana Marie Santos ──────────────────────────────────
            [0,  0, 'Tubero / Plumbing Repair',             'completed', 60],
            [0,  0, 'Palit Gripo at Toilet Bowl',            'completed', 45],
            [0,  2, 'Aircon General Cleaning',               'completed', 30],
            [0,  2, 'Aircon Refrigerant Refill',             'completed', 15],
            [0,  4, 'Deep Cleaning (Buong Bahay)',           'completed',  8],
            [0, 12, 'Lawn Mowing & Pag-aayos ng Bakuran',    'pending',    0],

            // ── CLIENT 1: Renz Dela Cruz ────────────────────────────────────
            [1,  1, 'Electrical Wiring & Repair',            'completed', 55],
            [1,  1, 'Palit ng Outlet, Switch & Breaker',     'completed', 40],
            [1,  6, 'Motorsiklo Tune-up & Check-up',         'completed', 25],
            [1,  6, 'Oil Change at Filter Replacement',      'completed', 10],
            [1,  8, 'Catering Services (Handaan)',            'accepted',   0],
            [1,  7, 'CCTV Camera Installation',              'pending',    0],

            // ── CLIENT 2: Marisol Fuentes ───────────────────────────────────
            [2,  3, 'Welding Services',                      'completed', 50],
            [2, 13, 'Home Service Haircut',                  'completed', 35],
            [2, 13, 'Hair Color & Treatment',                'completed', 20],
            [2,  7, 'Cellphone at Gadget Repair',            'completed', 12],
            [2, 11, 'Interior House Repainting',             'accepted',   0],
            [2,  5, 'Laundry at Pag-iistrika',               'pending',    0],

            // ── CLIENT 3: Bongbong Pascual ──────────────────────────────────
            [3, 10, 'Roofing Repair (Yero & Bubong)',        'completed', 65],
            [3,  9, 'Furniture Repair & Restoration',        'completed', 48],
            [3, 11, 'Exterior Painting',                     'completed', 33],
            [3,  9, 'Custom Shelves at Cabinet',             'completed', 18],
            [3, 12, 'Tree Trimming at Pruning',              'completed',  5],
            [3, 14, 'Lipat Bahay Assistance',                'cancelled', 70],

            // ── CLIENT 4: Jenny Gamalinda ───────────────────────────────────
            [4, 12, 'Lawn Mowing & Pag-aayos ng Bakuran',   'completed', 42],
            [4, 14, 'Hauling at Delivery Service',           'completed', 28],
            [4,  5, 'Regular House Cleaning',                'completed', 14],
            [4, 13, 'Manicure at Pedicure',                  'completed',  7],
            [4,  8, 'Sound System & Karaoke Setup',          'accepted',   0],
            [4,  0, 'Tubero / Plumbing Repair',              'pending',    0],

            // ── CLIENT 5: Rommel Bautista ───────────────────────────────────
            [5,  2, 'Aircon General Cleaning',               'completed', 38],
            [5,  2, 'Aircon Installation',                   'completed', 22],
            [5,  7, 'Piso WiFi Installation',                'completed', 10],
            [5,  0, 'Palit Gripo at Toilet Bowl',            'completed',  3],
            [5,  1, 'Panel Board Installation',              'pending',    0],

            // ── CLIENT 6: Lovely Salangsang ─────────────────────────────────
            [6, 13, 'Home Service Haircut',                  'completed', 44],
            [6, 13, 'Manicure at Pedicure',                  'completed', 29],
            [6,  8, 'Catering Services (Handaan)',            'completed', 16],
            [6, 12, 'Lawn Mowing & Pag-aayos ng Bakuran',   'completed',  9],
            [6,  4, 'Banyo at Kusina Deep Clean',            'cancelled', 55],
            [6, 11, 'Sari-sari Store Repainting',            'pending',    0],

            // ── CLIENT 7: Teresita Galvez ───────────────────────────────────
            [7,  0, 'Tubero / Plumbing Repair',              'completed', 52],
            [7,  4, 'Deep Cleaning (Buong Bahay)',            'completed', 37],
            [7, 13, 'Hair Color & Treatment',                'completed', 21],
            [7,  6, 'Oil Change at Filter Replacement',      'completed', 11],
            [7,  5, 'Regular House Cleaning',                'completed',  4],
            [7,  1, 'Electrical Wiring & Repair',            'accepted',   0],

            // ── CLIENT 8: Andrei Macasaet ───────────────────────────────────
            [8,  7, 'CCTV Camera Installation',              'completed', 58],
            [8,  9, 'Custom Shelves at Cabinet',             'completed', 43],
            [8,  1, 'Panel Board Installation',              'completed', 27],
            [8,  6, 'Motorsiklo Tune-up & Check-up',         'completed', 14],
            [8, 12, 'Tree Trimming at Pruning',              'completed',  4],
            [8,  2, 'Aircon Refrigerant Refill',             'pending',    0],

            // ── CLIENT 9: Reina Quisumbing ──────────────────────────────────
            [9, 11, 'Interior House Repainting',             'completed', 47],
            [9, 13, 'Home Service Haircut',                  'completed', 31],
            [9,  5, 'Regular House Cleaning',                'completed', 18],
            [9,  8, 'Catering Services (Handaan)',            'completed',  6],
            [9, 14, 'Lipat Bahay Assistance',                'pending',    0],

            // ── CLIENT 10: Noel Amponin ─────────────────────────────────────
            [10,  3, 'Welding Services',                     'completed', 61],
            [10, 10, 'Roofing Repair (Yero & Bubong)',       'completed', 46],
            [10,  6, 'Gulong at Brake Repair',               'completed', 23],
            [10,  0, 'Palit Gripo at Toilet Bowl',           'completed',  9],
            [10,  9, 'Furniture Repair & Restoration',       'completed',  3],
            [10,  2, 'Aircon General Cleaning',              'pending',    0],

            // ── CLIENT 11: Clarisse Tabada ──────────────────────────────────
            [11, 13, 'Manicure at Pedicure',                 'completed', 39],
            [11, 13, 'Hair Color & Treatment',               'completed', 24],
            [11,  4, 'Banyo at Kusina Deep Clean',           'completed', 13],
            [11, 12, 'Lawn Mowing & Pag-aayos ng Bakuran',  'completed',  5],
            [11,  7, 'Cellphone at Gadget Repair',           'accepted',   0],
            [11,  5, 'Laundry at Pag-iistrika',              'pending',    0],

            // ── CLIENT 12: Marvin Cabrales (new client) ────────────────────
            [12,  2, 'Aircon General Cleaning',              'completed', 36],
            [12,  1, 'Electrical Wiring & Repair',           'completed', 20],
            [12,  9, 'Furniture Repair & Restoration',       'completed',  8],
            [12,  6, 'Motorsiklo Tune-up & Check-up',        'accepted',   0],
            [12, 11, 'Sari-sari Store Repainting',           'pending',    0],

            // ── CLIENT 13: Shaina Tulabot (new client) ─────────────────────
            [13, 13, 'Home Service Haircut',                 'completed', 28],
            [13,  5, 'Regular House Cleaning',               'completed', 14],
            [13, 13, 'Manicure at Pedicure',                 'completed',  6],
            [13,  8, 'Catering Services (Handaan)',           'accepted',   0],

            // ── CLIENT 14: Natividad Cruz (new client) ──────────────────────
            [14,  4, 'Deep Cleaning (Buong Bahay)',          'completed', 19],
            [14,  0, 'Tubero / Plumbing Repair',             'completed',  7],
            [14, 14, 'Hauling at Delivery Service',          'completed',  2],
            [14, 12, 'Tree Trimming at Pruning',             'pending',    0],
        ];

        $bookings = [];
        foreach ($bookingDefs as $def) {
            [$clientIdx, $workerIdx, $serviceTitle, $status, $daysAgo] = $def;

            if (!isset($clients[$clientIdx]) || !isset($workers[$workerIdx])) continue;

            $client  = $clients[$clientIdx];
            $worker  = $workers[$workerIdx];
            $service = Service::where('worker_id', $worker->id)
                ->where('title', $serviceTitle)
                ->first();

            if (!$service) continue;

            $scheduledAt = $daysAgo > 0
                ? Carbon::now()->subDays($daysAgo)->setHour(rand(8, 17))->setMinute(0)
                : Carbon::now()->addDays(rand(1, 7))->setHour(rand(8, 17))->setMinute(0);

            $location = $barangays[array_rand($barangays)] . ', Tagum City';
            $notes    = $this->randomNote();

            $exists = Booking::where('client_id', $client->id)
                ->where('worker_id', $worker->id)
                ->where('service_id', $service->id)
                ->where('scheduled_at', $scheduledAt)
                ->exists();

            if (!$exists) {
                $booking = Booking::create([
                    'client_id'    => $client->id,
                    'worker_id'    => $worker->id,
                    'service_id'   => $service->id,
                    'location'     => $location,
                    'status'       => $status,
                    'scheduled_at' => $scheduledAt,
                    'notes'        => $notes,
                    'total_price'  => $service->price,
                ]);
                $bookings[] = $booking;
            }
        }
        return $bookings;
    }

    /* ── Reviews ──────────────────────────────────────────────────────────── */
    private function seedReviews(array $bookings): void
    {
        $comments = [
            5 => [
                'Napakagaling! Mabilis at maayos ang trabaho. Highly recommended talaga!',
                'Sobrang galing at on time pa! Hindi ko akalain na masisira ang problema namin sa ganoon kabilis. Babalik ako next time.',
                'Napaka-professional. Malinis ang trabaho at walang kalat na iniwan sa bahay. Salamat!',
                'Ang galing talaga! Sulit na sulit sa bayad. Nawala na ang problema namin agad.',
                'Perpekto ang trabaho! Talagang bihasa sa kanyang craft. 5 stars walang alinlangan.',
                'Satisfied na satisfied kami. Mabilis, maayos, at maaasahan talaga. Will book again!',
                'Hindi na kami maghahanap pa ng iba. Ito na ang aming go-to para sa ganitong trabaho!',
                'Dumating ng maaga, nagtrabaho nang maayos, at linis ang nagawa. Ano pa bang kelangan?',
                'Grabe ang galing — alam nya agad ang problema at naayos nang hindi pa nagtatagal. Sulit!',
                'First time ko mag-book dito at hindi ako nabigo. Magaling, magalang, at propesyonal.',
                'Ang resulta ay mas maganda pa sa inaasahan ko. Talagang may kalidad ang trabaho nito.',
                'Nagtanong-tanong pa siya tungkol sa problema bago magsimula — gustong maunawaan ang sitwasyon. Excellent!',
                'Lubos akong nasiyahan. Maayos na kausap, malinaw sa presyo, at napakabilis ng trabaho.',
                'Inirekomenda sa akin ng kaibigan ko at tama siya — sobrang husay! Siguradong mag-book ulit.',
            ],
            4 => [
                'Magaling at mabilis ang trabaho. Konting pagpapabuti lang sana sa oras ng dating, pero overall okay.',
                'Mahusay ang serbisyo. Baka mag-request ulit next month.',
                'Malinis ang trabaho at maayos. Maaasahan. Iirecommend ko sa mga kaibigan.',
                'Maganda ang resulta. Sana lang mas maaga pa dumating, pero natapos naman ng maayos.',
                'Solid ang trabaho. Medyo matagal lang ng konti sa pagsisimula, pero napakagaling ng output.',
                'Hindi ako disappointed. Malinaw ang komunikasyon bago at pagkatapos ng trabaho.',
                'Okay na okay ang serbisyo. Gagamitin ko ulit kapag may katulad na pangangailangan.',
                'Maganda ang trabaho. Kaunti lang na reklamo — sana mas maayos ang pag-update ng status.',
                'Mabilis at maayos. Natutuwa kami sa resulta. Minus isa dahil mejo late ng dumating.',
            ],
            3 => [
                'Pwede na ang trabaho, pero medyo matagal ang pag-ayos kaysa sa inaasahan.',
                'Okay lang, pero sana mas maayos ang komunikasyon sa akin bago dumating.',
                'Natapos naman ang trabaho, konting delay lang sa simula. Paborito ko pa rin.',
                'Average lang. Hindi masyadong impressive pero natapos ang trabaho.',
                'Sige na, okay naman pero marami pa ring room for improvement sa kanyang serbisyo.',
            ],
        ];

        foreach ($bookings as $booking) {
            if ($booking->status !== 'completed') continue;
            if (Review::where('booking_id', $booking->id)->exists()) continue;

            $rating  = $this->weightedRating();
            $pool    = $comments[$rating] ?? $comments[4];
            $comment = $pool[array_rand($pool)];

            Review::create([
                'booking_id' => $booking->id,
                'client_id'  => $booking->client_id,
                'worker_id'  => $booking->worker_id,
                'service_id' => $booking->service_id,
                'rating'     => $rating,
                'comment'    => $comment,
            ]);
        }
    }

    /* ── Messages ─────────────────────────────────────────────────────────── */
    private function seedMessages(array $clients, array $workers): void
    {
        $conversations = [
            [
                $clients[0], $workers[0],
                'Magandang umaga! Pwede po magtanong tungkol sa plumbing repair?',
                'Oo, magandang umaga din! Saan po ang problema sa plumbing nyo?',
                'Sa banyo po. May leaking pipe sa ilalim ng sink.',
                'Ah okay, kaya po yan. Mag-schedule po tayo para ma-check natin ang problema. Kelan po kayo available?',
                'Pwede po ba bukas ng hapon? Mga 2pm?',
                'Sige po! Confirmed ang appointment bukas ng 2pm. Padadalhan ko kayo ng reminder.',
            ],
            [
                $clients[1], $workers[2],
                'Magkano po ang aircon cleaning ninyo?',
                'Ang aming rate ay ₱600 per unit po. Kasama na ang lahat ng cleaning materials.',
                'Dalawang unit po kami. May discount ba?',
                'Meron po! Dalawang unit ay ₱1,100 na lang. May libre pang minor check-up.',
                'Sige po, mag-book na kami. Salamat!',
            ],
            [
                $clients[2], $workers[13],
                'Available po kayo ngayong Sabado para sa haircut at hair color?',
                'Oo po, available ako! Anong oras kayo gusto?',
                'Mga 10am po okay ba?',
                'Okay po ang 10am! Ano pong estilo at kulay ang gusto ninyo?',
                'Basta presentable at natural lang po. Ikaw na bahala.',
                'Sige po! Mag-aabot pa ako ng color swatches para mapili ninyo. Hintayin ko kayong confirmation.',
            ],
            [
                $clients[3], $workers[11],
                'Kumusta, magpapakulay ako ng buong sala at dalawang kwarto. Magkano?',
                'Depende po sa sukat ng sala at kwarto. Pwede bang bumalik para makita ang property?',
                'Sige po! Nasa Magugpo East kami. Anong oras okay sa inyo bukas?',
                'Pwede po ako ng 9am bukas. Dalhin ko ang color chart para makapili kayo.',
                'Salamat po! Padadalhan ko kayo ng address later.',
            ],
            [
                $clients[4], $workers[8],
                'Gusto ko po mag-book ng catering para sa kaarawan ng anak ko. 50 persons.',
                'Maligayang kaarawan ng anak ninyo! Para sa 50 persons ay ₱17,500 po ang minimum. 5-dish menu.',
                'Pwede bang malaman ang menu options at may lechon ba kayo?',
                'Oo po, may lechon option kami at pwedeng dagdag sa package. Pabibigyan ko ng full menu list.',
                'Salamat! Mag-eexpect po kami ng menu. Kailan ninyo masesend?',
                'Bukas po ng umaga sisend na ako. Maraming salamat sa tiwala!',
            ],
            [
                $clients[7], $workers[4],
                'Magandang hapon po! Pwede bang mag-book ng deep cleaning para sa Sabado?',
                'Oo po, available kami next Saturday! Gaano kalaki ang bahay ninyo?',
                '3 bedroom po. Sala, 2 banyo, at maliit na kusina.',
                'Para sa 3BR ay ₱1,500 po kasama na ang lahat ng materials. Saan po kayo sa Tagum?',
                'Sa Mankilam po kami. Pwede po ng 8am?',
                'Sige po! Confirmed ang Sabado ng 8am. Kita tayo doon!',
            ],
            [
                $clients[8], $workers[7],
                'Gusto ko po ng CCTV sa aming tindahan. Magkano para sa 4 cameras?',
                'Para sa 4-camera system ay nag-uusap na kami ng ₱8,000-₱10,000 depende sa specs ng camera.',
                'May mas basic option ba na around ₱6,000?',
                'Meron po! ₱6,500 para sa 4 basic cameras na may 1TB storage at remote viewing setup kasama.',
                'Okay po yan! Kailan kayo pwede mag-ocular?',
                'Pwede po ako ngayong linggo. Tues o Thursday ay libre ako.',
            ],
            [
                $clients[12], $workers[6],
                'Puwede bang mag-tune-up ng Honda Click ko? Di maayos na ata ang engine.',
                'Oo po, kaya ko yan! Ilang taon na ang motorsiklo ninyo?',
                '2019 po. Apat na taon na pero mababa lang mileage.',
                'Complete tune-up kasama oil change at spark plug ay ₱450 po lahat. Kaya ko bukas.',
                'Okay po! Anong oras kayo available sa Cuambogan?',
                'Bukas po ng 8am hanggang 12nn ako. Maaga kayong pumunta para agad na matapos.',
            ],
        ];

        foreach ($conversations as $convo) {
            [$client, $worker] = [$convo[0], $convo[1]];
            $messages = array_slice($convo, 2);

            $relatedBooking = Booking::where('client_id', $client->id)
                ->where('worker_id', $worker->id)
                ->first();

            $sentAt = Carbon::now()->subDays(rand(2, 20));
            foreach ($messages as $i => $body) {
                $sender   = $i % 2 === 0 ? $client : $worker;
                $receiver = $i % 2 === 0 ? $worker : $client;
                $sentAt   = (clone $sentAt)->addMinutes(rand(2, 30));

                $exists = Message::where('sender_id', $sender->id)
                    ->where('receiver_id', $receiver->id)
                    ->where('body', $body)
                    ->exists();

                if (!$exists) {
                    Message::create([
                        'sender_id'   => $sender->id,
                        'receiver_id' => $receiver->id,
                        'booking_id'  => $relatedBooking?->id,
                        'body'        => $body,
                        'read_at'     => $i < count($messages) - 1 ? $sentAt : null,
                        'created_at'  => $sentAt,
                        'updated_at'  => $sentAt,
                    ]);
                }
            }
        }
    }

    /* ── Reports ──────────────────────────────────────────────────────────── */
    private function seedReports(array $clients, array $workers): void
    {
        $reportDefs = [
            [
                'reporter' => $clients[0],
                'reported' => $workers[3],  // Jessie - welding
                'reason'   => 'No-show / Hindi dumating',
                'desc'     => 'Nag-book ako pero hindi dumating ang worker sa itinakdang oras. Hindi rin nagpaalam o nag-message.',
                'status'   => 'pending',
            ],
            [
                'reporter' => $clients[2],
                'reported' => $workers[6],  // Ben - motorcycle
                'reason'   => 'Hindi maayos ang trabaho',
                'desc'     => 'Ang motorcycle ko ay hindi pa rin nag-aayos pagkatapos ng tune-up. May bagong issue pa na lumabas.',
                'status'   => 'resolved',
            ],
            [
                'reporter' => $clients[4],
                'reported' => $workers[10], // Jun - roofing
                'reason'   => 'Sobrang mahal na additional charges',
                'desc'     => 'May dagdag na bayad na hindi pinagusapan noon. Sana transparent ang presyo bago magsimula ng trabaho.',
                'status'   => 'pending',
            ],
            [
                'reporter' => $clients[1],
                'reported' => $workers[5],  // Gina - cleaning
                'reason'   => 'Hindi maayos ang serbisyo',
                'desc'     => 'Ang cleaning ay hindi masyadong thorough. Marami pang alikabok sa mga sulok ng kwarto pagkatapos.',
                'status'   => 'pending',
            ],
            [
                'reporter' => $clients[7],
                'reported' => $workers[3],  // Jessie - welding (2nd complaint)
                'reason'   => 'Nangutang sa kliyente',
                'desc'     => 'Humingi ang worker ng advance payment na higit sa napagkasunduan. Hindi pa nagbabalik ang sukli hanggang ngayon.',
                'status'   => 'pending',
            ],
            [
                'reporter' => $clients[9],
                'reported' => $workers[10], // Jun - roofing (resolved)
                'reason'   => 'Sinadyang pinsalain ang ari-arian',
                'desc'     => 'Pagkatapos ng roofing job, may nalaman kaming nasirang plywood na hindi nila ina-admit.',
                'status'   => 'resolved',
            ],
            [
                'reporter' => $clients[5],
                'reported' => $workers[14], // Danilo - transport
                'reason'   => 'Hindi maingat sa mga gamit',
                'desc'     => 'Ilang piraso ng aming kasangkapan ang nabali habang inililipat. Hindi inamin ng worker.',
                'status'   => 'pending',
            ],
            [
                'reporter' => $clients[10],
                'reported' => $workers[3],  // Jessie - third complaint (leads to warn/suspend)
                'reason'   => 'Paulit-ulit na paglabag sa oras',
                'desc'     => 'Tatlong beses na na-late ng malubha ang worker na ito. Nakakaapekto na sa aming negosyo.',
                'status'   => 'pending',
            ],
        ];

        foreach ($reportDefs as $rd) {
            $exists = Report::where('reporter_id', $rd['reporter']->id)
                ->where('reported_id', $rd['reported']->id)
                ->where('reason', $rd['reason'])
                ->exists();

            if (!$exists) {
                Report::create([
                    'reporter_id' => $rd['reporter']->id,
                    'reported_id' => $rd['reported']->id,
                    'reason'      => $rd['reason'],
                    'description' => $rd['desc'],
                    'status'      => $rd['status'],
                ]);
            }
        }
    }

    /* ── Calendar Tasks ───────────────────────────────────────────────────── */
    private function seedCalendarTasks(array $workers, array $bookings): void
    {
        $taskDefs = [
            // Rodrigo (plumbing) - 3 upcoming jobs
            ['wi' => 0, 'title' => 'Plumbing repair — Brgy. Magugpo Norte',           'daysFromNow' => 1, 'hour' => 9,  'mins' => 120],
            ['wi' => 0, 'title' => 'Palit gripo at shower — Brgy. San Agustin',       'daysFromNow' => 3, 'hour' => 14, 'mins' => 90],
            ['wi' => 0, 'title' => 'Drainage check-up — Brgy. Visayan Village',       'daysFromNow' => 5, 'hour' => 10, 'mins' => 60],

            // Marlon (electrical) - 2 upcoming jobs
            ['wi' => 1, 'title' => 'Panel board installation — Brgy. Apokon',         'daysFromNow' => 2, 'hour' => 8,  'mins' => 240],
            ['wi' => 1, 'title' => 'Outlet replacement — Brgy. Cuambogan',            'daysFromNow' => 4, 'hour' => 13, 'mins' => 120],

            // Lito (aircon) - 3 upcoming jobs
            ['wi' => 2, 'title' => 'Aircon cleaning — Brgy. Magugpo Poblacion',       'daysFromNow' => 1, 'hour' => 10, 'mins' => 90],
            ['wi' => 2, 'title' => 'Refrigerant refill — Brgy. Mankilam',             'daysFromNow' => 2, 'hour' => 15, 'mins' => 120],
            ['wi' => 2, 'title' => 'Aircon installation — Brgy. Nueva Fuerza',        'daysFromNow' => 6, 'hour' => 9,  'mins' => 180],

            // Nene (cleaning) - 2 upcoming jobs
            ['wi' => 4, 'title' => 'Deep house cleaning — Brgy. La Filipina',         'daysFromNow' => 1, 'hour' => 8,  'mins' => 300],
            ['wi' => 4, 'title' => 'Banyo at kusina clean — Brgy. Apokon',            'daysFromNow' => 3, 'hour' => 11, 'mins' => 180],

            // Criselda (catering) - event setup
            ['wi' => 8, 'title' => 'Event catering setup — Brgy. Visayan Village',    'daysFromNow' => 4, 'hour' => 6,  'mins' => 480],
            ['wi' => 8, 'title' => 'Sound system setup — Brgy. San Agustin',          'daysFromNow' => 7, 'hour' => 14, 'mins' => 240],

            // Rhoda (beauty) - home visits
            ['wi' => 13, 'title' => 'Haircut at hair color — Brgy. Mankilam',         'daysFromNow' => 1, 'hour' => 11, 'mins' => 120],
            ['wi' => 13, 'title' => 'Manicure + pedicure home visit — Brgy. Apokon',  'daysFromNow' => 3, 'hour' => 14, 'mins' => 90],
        ];

        foreach ($taskDefs as $td) {
            if (!isset($workers[$td['wi']])) continue;
            $worker = $workers[$td['wi']];
            $scheduledAt = Carbon::now()
                ->addDays($td['daysFromNow'])
                ->setHour($td['hour'])
                ->setMinute(0)
                ->setSecond(0);

            CalendarTask::firstOrCreate(
                ['user_id' => $worker->id, 'title' => $td['title']],
                [
                    'scheduled_at'     => $scheduledAt,
                    'duration_minutes' => $td['mins'],
                    'is_completed'     => false,
                ]
            );
        }
    }

    /* ── Recompute ratings from actual reviews ────────────────────────────── */
    private function updateRatings(array $workers): void
    {
        foreach ($workers as $worker) {
            $reviews = Review::where('worker_id', $worker->id)->get();
            if ($reviews->isEmpty()) continue;

            $avg   = round($reviews->avg('rating'), 2);
            $count = $reviews->count();

            if ($worker->workerProfile) {
                $worker->workerProfile->update([
                    'average_rating' => $avg,
                    'total_reviews'  => $count,
                ]);
            }
        }
    }

    /* ── Helpers ──────────────────────────────────────────────────────────── */
    private function weightedRating(): int
    {
        $weights = [3 => 8, 4 => 32, 5 => 60];
        $rand = rand(1, 100);
        $cum  = 0;
        foreach ($weights as $rating => $weight) {
            $cum += $weight;
            if ($rand <= $cum) return $rating;
        }
        return 5;
    }

    private function randomNote(): string
    {
        $notes = [
            'Pakidating po ng maaga. Nandoon na kami ng 8am.',
            'May alagang hayop kami sa bahay — dalawang aso po. Okay lang ba?',
            'Pakidalhan ng sariling tools at materials kung kailangan.',
            'Bahay lang kami sa umaga, dapat matapos bago mag-tanghali.',
            'Dalawa kaming nasa bahay. Magtanong lang po sa pintuan.',
            'Pakidating po ng may ID para sa seguridad ng kapitbahay.',
            'Available kami buong araw. Anytime po kayo.',
            'Bago po kayong dumating, magtawag muna para masiguro na nandoon kami.',
            'Sa likod ng bahay po ang problema. Hanapin lang ang gate.',
            'Tawagan po ako sa number na nakalagay para mabilis na mapuntahan.',
        ];
        return $notes[array_rand($notes)];
    }
}
