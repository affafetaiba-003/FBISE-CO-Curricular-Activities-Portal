<?php

namespace Database\Seeders;

use App\Models\Athlete;
use App\Models\Faq;
use App\Models\GalleryAlbum;
use App\Models\Game;
use App\Models\Institute;
use App\Models\Invitation;
use App\Models\InvitationRecipient;
use App\Models\News;
use App\Models\Reply;
use App\Models\Setting;
use App\Models\SportEvent;
use App\Models\SupportChat;
use App\Models\User;
use App\Notifications\PortalNotification;
use App\Support\Reference;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Fictional demonstration data for client evaluation.
 * Nothing here is real FBISE data. All demo accounts use the password: Demo@12345
 */
class DemoSeeder extends Seeder
{
    private const PASSWORD = 'Demo@12345';

    public function run(): void
    {
        config(['portal.mail_notifications' => false]);

        // ---- Administrators -------------------------------------------------
        $super = User::create([
            'name' => 'Super Admin (Demo)', 'username' => 'superadmin', 'email' => 'superadmin@demo.test',
            'password' => self::PASSWORD, 'role' => User::ROLE_SUPER_ADMIN, 'email_verified_at' => now(),
        ]);
        $admin = User::create([
            'name' => 'Sports Officer (Demo)', 'username' => 'admin', 'email' => 'admin@demo.test',
            'password' => self::PASSWORD, 'role' => User::ROLE_ADMIN, 'email_verified_at' => now(),
        ]);

        Setting::put('eligibility_cutoff_date', now()->endOfYear()->toDateString());

        // ---- Games ----------------------------------------------------------
        $games = collect([
            ['Cricket', 'team', 'boys', 'hssc', 19, 11, 15, 'Inter-college cricket for boys (HSSC).'],
            ['Football', 'team', 'boys', 'ssc', 16, 11, 18, 'Inter-school football for boys (SSC).'],
            ['Volleyball', 'team', 'girls', 'both', 19, 6, 12, 'Volleyball for girls at SSC and HSSC level.'],
            ['Basketball', 'team', 'boys', 'both', 19, 5, 12, 'Basketball for boys at SSC and HSSC level.'],
            ['Badminton', 'individual', 'girls', 'both', 19, 1, 2, 'Singles and doubles badminton for girls.'],
            ['Table Tennis', 'individual', 'mixed', 'both', 19, 1, 2, 'Open table tennis for boys and girls.'],
            ['Athletics', 'individual', 'boys', 'ssc', 16, 1, 6, 'Track events for boys (SSC).'],
        ])->mapWithKeys(fn ($g) => [$g[0] => Game::create([
            'name' => $g[0], 'slug' => Str::slug($g[0]), 'category' => $g[1], 'gender' => $g[2], 'level' => $g[3],
            'max_age' => $g[4], 'min_team_size' => $g[5], 'max_team_size' => $g[6], 'description' => $g[7],
            'eligibility' => "Students enrolled in the nominating institute.\nAge limit: {$g[4]} years on the eligibility cut-off date.\nValid school registration number required. (Demo text)",
            'rules' => "Matches are played under the rules of the relevant national federation.\nEach institute must bring its own kit.\nThe decision of the organising committee is final. (Demo text)",
            'is_active' => true, 'is_running' => $g[0] === 'Cricket',
        ])]);

        // ---- Institutes -----------------------------------------------------
        $instituteData = [
            ['Model College for Boys (Demo)', 'DEMO-C01', 'Islamabad Urban', 'college', 'boys', 'approved'],
            ['Federal Girls College (Demo)', 'DEMO-C02', 'Islamabad Urban', 'college', 'girls', 'approved'],
            ['City Public School (Demo)', 'DEMO-S01', 'Rawalpindi', 'school', 'coed', 'approved'],
            ['Hill View Boys School (Demo)', 'DEMO-S02', 'Islamabad Rural', 'school', 'boys', 'approved'],
            ['Valley Girls School (Demo)', 'DEMO-S03', 'Gilgit-Baltistan', 'school', 'girls', 'pending'],
        ];
        $institutes = collect();
        foreach ($instituteData as $i => [$name, $code, $region, $type, $category, $status]) {
            $n = $i + 1;
            $user = User::create([
                'name' => "Focal Person {$n} (Demo)", 'username' => "institute{$n}", 'email' => "institute{$n}@demo.test",
                'phone' => '0300-000000'.$n, 'password' => self::PASSWORD, 'role' => User::ROLE_INSTITUTE, 'email_verified_at' => now(),
            ]);
            $institutes->push(Institute::create([
                'user_id' => $user->id, 'name' => $name, 'code' => $code, 'region' => $region, 'type' => $type, 'category' => $category,
                'address' => "Demo address {$n}, {$region}", 'focal_person' => "Focal Person {$n} (Demo)", 'phone' => '0300-000000'.$n,
                'email' => "institute{$n}@demo.test", 'status' => $status,
                'approved_at' => $status === 'approved' ? now()->subMonths(2) : null, 'approved_by' => $status === 'approved' ? $super->id : null,
            ]));
        }

        // ---- Players --------------------------------------------------------
        $boys = ['Ahmed', 'Ali', 'Hamza', 'Usman', 'Bilal', 'Hassan', 'Saad', 'Zain', 'Umar', 'Fahad', 'Danish', 'Talha', 'Haris', 'Arham', 'Rayyan', 'Shayan', 'Moiz', 'Ibrahim'];
        $girls = ['Ayesha', 'Fatima', 'Zainab', 'Maryam', 'Hira', 'Iqra', 'Sana', 'Amna', 'Khadija', 'Noor', 'Eman', 'Areeba', 'Mahnoor', 'Laiba', 'Hafsa', 'Rida'];
        $fathers = ['Tariq', 'Khalid', 'Imran', 'Javed', 'Nadeem', 'Asif', 'Rashid', 'Shahid', 'Kamran', 'Waseem'];

        foreach ($institutes as $idx => $institute) {
            $college = $institute->type === 'college';
            $genders = match ($institute->category) {
                'boys' => ['male'], 'girls' => ['female'], default => ['male', 'female'],
            };
            for ($k = 0; $k < 18; $k++) {
                $gender = $genders[$k % count($genders)];
                $first = $gender === 'male' ? $boys[$k % count($boys)] : $girls[$k % count($girls)];
                $class = $college ? (string) (11 + $k % 2) : (string) (8 + $k % 3);
                $age = $college ? 16 + ($k % 3) : 13 + ($k % 3);
                // One deliberately over-age player per institute, to demonstrate age validation.
                if ($k === 17) {
                    $age = $college ? 21 : 18;
                }
                $institute->players()->create([
                    'name' => "{$first} Demo".($k + 1), 'father_name' => $fathers[$k % count($fathers)].' (Demo)',
                    'date_of_birth' => Carbon::create(now()->year - $age, 1 + ($k % 12), 1 + ($k % 27)),
                    'gender' => $gender, 'class' => $class,
                    'registration_no' => sprintf('DEMO-%d-%04d', $idx + 1, $k + 1), 'is_active' => true,
                ]);
            }
        }

        // ---- Team profile ---------------------------------------------------
        $college1 = $institutes[0];
        $team = $college1->teams()->create([
            'game_id' => $games['Cricket']->id, 'name' => 'College Cricket XI (Demo)', 'gender' => 'boys', 'level' => 'hssc',
            'coach_name' => 'Coach Demo', 'coach_phone' => '0301-0000000', 'manager_name' => 'Manager Demo', 'manager_phone' => '0302-0000000',
        ]);
        $team->players()->sync($college1->players()->take(13)->pluck('id'));

        // ---- Invitations ----------------------------------------------------
        $approved = $institutes->where('status', 'approved');
        $make = function (string $game, string $type, string $subject, Carbon $deadline, $recipients, string $status = 'published') use ($games, $admin) {
            $inv = Invitation::create([
                'reference_no' => Reference::invitation(), 'game_id' => $games[$game]->id, 'subject' => $subject,
                'body' => "To the Heads of FBISE Affiliated Institutions,\n\nThe FBISE Sports Directorate is organising the {$game} championship (demonstration invitation). Eligible institutes are requested to submit their reply through the Sports Management Portal before the deadline.\n\nPlease ensure that all nominated students meet the age and eligibility requirements published with this invitation.\n\nSports Directorate\nFBISE (Demo)",
                'reply_type' => $type, 'status' => $status, 'recipient_criteria' => ['mode' => 'all'],
                'published_at' => $status === 'published' ? now()->subDays(5) : null, 'deadline_at' => $deadline, 'created_by' => $admin->id,
            ]);
            if ($status === 'published') {
                foreach ($recipients as $institute) {
                    InvitationRecipient::create(['invitation_id' => $inv->id, 'institute_id' => $institute->id]);
                }
            }

            return $inv;
        };

        $cricket = $make('Cricket', 'nomination', 'Nomination of Cricket Teams for Inter-College Championship (Demo)', now()->addDays(7)->setTime(17, 0),
            $approved->where('type', 'college')->where('category', '!=', 'girls'));
        $volleyball = $make('Volleyball', 'nomination', 'Nomination of Volleyball Teams — Girls (Demo)', now()->subDays(1)->setTime(17, 0),
            $approved->whereIn('category', ['girls', 'coed']));
        $badminton = $make('Badminton', 'participation', 'Confirmation of Participation — Badminton (Demo)', now()->addDays(2)->setTime(12, 0),
            $approved->whereIn('category', ['girls', 'coed']));
        $make('Football', 'nomination', 'Inter-School Football Championship (Draft, Demo)', now()->addDays(14), collect(), 'draft');

        // Seen flags
        InvitationRecipient::query()->where('institute_id', '!=', $institutes[3]->id)->update(['seen_at' => now()->subDays(3)]);

        // ---- Replies --------------------------------------------------------
        $cricketReply = Reply::create([
            'invitation_id' => $cricket->id, 'institute_id' => $college1->id, 'type' => 'nomination', 'status' => 'submitted',
            'participating' => true, 'coach_name' => 'Coach Demo', 'coach_phone' => '0301-0000000',
            'manager_name' => 'Manager Demo', 'manager_phone' => '0302-0000000',
            'acknowledgement_no' => Reference::acknowledgement(), 'submitted_at' => now()->subDays(1),
        ]);
        $cricketReply->players()->sync($college1->players()->where('gender', 'male')->take(13)->pluck('id'));

        $girlsCollege = $institutes[1];
        $vReply = Reply::create([
            'invitation_id' => $volleyball->id, 'institute_id' => $girlsCollege->id, 'type' => 'nomination', 'status' => 'selected',
            'participating' => true, 'coach_name' => 'Coach Demo (Girls)', 'acknowledgement_no' => Reference::acknowledgement(),
            'submitted_at' => now()->subDays(3), 'reviewed_at' => now()->subDays(1), 'reviewed_by' => $admin->id, 'selected_at' => now()->subHours(12),
        ]);
        $vReply->players()->sync($girlsCollege->players()->take(10)->pluck('id')->mapWithKeys(fn ($id, $i) => [$id => ['is_selected' => $i < 8]])->all());

        $bReply = Reply::create([
            'invitation_id' => $badminton->id, 'institute_id' => $institutes[2]->id, 'type' => 'participation', 'status' => 'returned',
            'participating' => false, 'non_participation_reason' => 'Examinations during the event dates.',
            'admin_remarks' => 'Please confirm whether your institute can participate on the alternate dates announced. (Demo)',
            'acknowledgement_no' => Reference::acknowledgement(), 'submitted_at' => now()->subDays(2), 'reviewed_at' => now()->subDay(), 'reviewed_by' => $admin->id,
        ]);

        // ---- Query ----------------------------------------------------------
        $q = $institutes[2]->queries()->create([
            'invitation_id' => $badminton->id, 'subject' => 'Can we nominate doubles players? (Demo)', 'status' => 'open', 'last_message_at' => now()->subHours(5),
        ]);
        $q->messages()->create(['user_id' => $institutes[2]->user_id, 'body' => 'Does this invitation cover doubles events as well as singles? (Demo message)']);

        // ---- Notifications --------------------------------------------------
        $admin->notify(new PortalNotification('Reply submitted: '.$cricket->reference_no, "{$college1->name} submitted a Team Nomination for Cricket.", route('admin.replies.show', $cricketReply)));
        $college1->user->notify(new PortalNotification('New invitation: Cricket', "{$cricket->reference_no} — reply by ".$cricket->deadline_at->format('d M Y, h:i A'), route('institute.invitations.show', $cricket)));
        $institutes[2]->user->notify(new PortalNotification('Reply returned for correction', 'FBISE has returned your Badminton reply for correction.', route('institute.replies.show', $badminton)));

        // ---- News, events, announcements ------------------------------------
        $news = [
            ['announcement', 'Sports calendar for the academic year published (Demo)', 'The FBISE Sports Directorate has published the annual sports calendar for affiliated institutions. (Demo announcement)', null, null],
            ['notification', 'Invitations for Inter-College Cricket issued to institutes (Demo)', 'Eligible colleges should check their portal inbox and submit nominations before the deadline. (Demo notification)', null, null],
            ['event', 'Inter-College Cricket Championship (Demo)', 'Matches will be held according to the schedule shared with selected institutes. (Demo event)', now()->addDays(20), 'Demo Sports Ground, Islamabad'],
            ['event', 'Girls Volleyball Finals (Demo)', 'Final round for selected teams. (Demo event)', now()->addDays(30), 'Demo Sports Complex'],
            ['news', 'Online portal replaces paper correspondence for sports (Demo)', 'Institutes can now receive invitations and submit nominations online through the FBISE Sports Management Portal. (Demo news)', null, null],
            ['news', 'Training session for institute focal persons (Demo)', 'A short orientation on using the portal will be arranged for institute focal persons. (Demo news)', null, null],
        ];
        foreach ($news as $i => [$cat, $title, $summary, $date, $venue]) {
            News::create([
                'title' => $title, 'slug' => Str::slug($title), 'category' => $cat, 'summary' => $summary,
                'body' => $summary."\n\nThis is sample content created for demonstration purposes only and does not represent an official FBISE notice.",
                'reference_no' => $cat === 'notification' ? $cricket->reference_no : null,
                'event_date' => $date, 'venue' => $venue, 'game_id' => str_contains($title, 'Cricket') ? $games['Cricket']->id : (str_contains($title, 'Volleyball') ? $games['Volleyball']->id : null),
                'is_published' => true, 'published_at' => now()->subDays(10 - $i), 'created_by' => $admin->id,
            ]);
        }

        // ---- FAQs -----------------------------------------------------------
        $faqs = [
            ['Registration', 'How does an institute register?', 'Choose "Institute Registration", fill in your institute and focal person details, and submit. FBISE verifies the details and activates the account. You will receive an email when approved.'],
            ['Login', 'I forgot my password. What should I do?', 'Use "Forgot password?" on the login page. A reset link is sent to your registered email. After 7 failed attempts an account is locked for 15 minutes.'],
            ['Participation', 'Where do I find invitations from FBISE?', 'Signed-in institutes see all invitations in the Invitations Inbox and on the dashboard, with a countdown to each deadline.'],
            ['Team Nomination', 'Do I have to type player details for every nomination?', 'No. Add students once to your Player Register, then tick them in any nomination form. You can also save Team Profiles and load them with one click.'],
            ['Player Eligibility', 'How is player age checked?', 'The portal calculates each player\'s age on the eligibility cut-off date shown in the invitation and checks it against the game\'s age limit, gender and level before submission.'],
            ['Deadlines', 'Can I change my reply after submitting?', 'Yes, until the deadline. After the deadline the reply is locked, unless FBISE returns it to you for correction.'],
            ['Acknowledgements', 'How do I prove that we submitted?', 'Every submission gets an acknowledgement number and a downloadable PDF receipt.'],
            ['Team Selection', 'Does approval mean my team is selected?', 'No. Approval confirms your reply is complete and valid. Selection is a separate decision by FBISE, and selected institutes receive a selection letter in the portal.'],
        ];
        foreach ($faqs as $i => [$cat, $question, $answer]) {
            Faq::create(['category' => $cat, 'question' => $question, 'answer' => $answer, 'sort_order' => $i, 'is_published' => true]);
        }

        // ---- Gallery (albums only; upload photos from the admin panel) ------
        GalleryAlbum::create(['title' => 'Inter-College Cricket (Demo Album)', 'slug' => 'inter-college-cricket-demo', 'event_name' => 'Cricket Championship', 'game_id' => $games['Cricket']->id, 'year' => now()->year, 'description' => 'Demo album. Upload photos from Admin → Gallery.', 'is_published' => true]);
        GalleryAlbum::create(['title' => 'Girls Volleyball (Demo Album)', 'slug' => 'girls-volleyball-demo', 'event_name' => 'Volleyball Finals', 'game_id' => $games['Volleyball']->id, 'year' => now()->year - 1, 'description' => 'Demo album.', 'is_published' => true]);

        // ---- Events & Trials timeline ------------------------------------
        $events = [
            ['Inter-College Cricket Championship — League Stage', 'tournament', 'Cricket', 'Islamabad Urban', 'Demo Sports Ground A', 6, 12, '9:00 AM', 'League matches between nominated college teams. Teams report 30 minutes before their first match with kit and student cards.'],
            ['Regional Football Trials — Boys U-16', 'trial', 'Football', 'Rawalpindi', 'Demo Stadium, Rawalpindi', 9, 9, '8:30 AM', 'Open trials for students nominated by their schools. Bring sports shoes, water and your school ID card.'],
            ['Girls Volleyball Selection Camp', 'camp', 'Volleyball', 'Islamabad Urban', 'Demo Sports Complex Hall 2', 14, 18, '10:00 AM', 'Five-day camp for shortlisted players. Final squad announced on the last day.'],
            ['Table Tennis Open — Regional Trials', 'trial', 'Table Tennis', 'Islamabad Rural', 'Demo Community Hall', 20, 20, '9:30 AM', 'Singles trials for boys and girls. Rackets available on request.'],
            ['Athletics Meet — Track Finals', 'final', 'Athletics', 'Federal Cantonments', 'Demo Athletics Track', 27, 28, '8:00 AM', '100m, 400m and 4×100m relay finals for SSC boys.'],
            ['Basketball Inter-School Trials', 'trial', 'Basketball', 'Gilgit-Baltistan', 'Demo School Court', 33, 33, '10:00 AM', 'Trials for the regional basketball squad.'],
            ['Badminton Doubles Championship', 'tournament', 'Badminton', 'Islamabad Urban', 'Demo Indoor Arena', -20, -18, null, 'Completed. Results published in News.'],
        ];
        foreach ($events as [$title, $type, $game, $region, $venue, $start, $end, $time, $desc]) {
            SportEvent::create([
                'title' => $title.' (Demo)', 'type' => $type, 'game_id' => $games[$game]->id, 'region' => $region, 'venue' => $venue,
                'starts_on' => now()->addDays($start)->toDateString(), 'ends_on' => now()->addDays($end)->toDateString(), 'start_time' => $time,
                'description' => $desc, 'status' => $start < 0 ? 'completed' : 'scheduled', 'is_published' => true,
            ]);
        }

        // ---- Athlete Spotlight (fictional students) ----------------------
        $athletes = [
            ['Hamza Rafiq (Demo)', 'record', 'Athletics', $institutes[3], 'Islamabad Rural', 'ssc', 'Broke the regional U-16 400m record after two seasons of early-morning training',
                "Hamza started running on his school's dirt track in Class 7. With his coach's training plan and a lot of 6 AM sessions, he cut more than three seconds off his best time in a year.\n\nHe says the record belongs to his whole relay team, who pushed him in every practice.",
                [['label' => 'Best 400m', 'value' => '51.2 s'], ['label' => 'Medals', 'value' => '4'], ['label' => 'Seasons', 'value' => '2']],
                [['year' => (string) (now()->year - 1), 'title' => 'First inter-school meet', 'detail' => 'Finished 5th in the 400m'], ['year' => (string) now()->year, 'title' => 'Regional record', 'detail' => 'Won the U-16 400m final'], ['year' => (string) now()->year, 'title' => 'Relay gold', 'detail' => 'Anchored the 4×100m team']], true],
            ['Mahnoor Iqbal (Demo)', 'champion', 'Badminton', $institutes[1], 'Islamabad Urban', 'hssc', 'Captained her college to the doubles title without dropping a game',
                "Mahnoor balanced pre-board exams with evening practice, and led a young squad through five rounds to the final.",
                [['label' => 'Matches won', 'value' => '12'], ['label' => 'Titles', 'value' => '2'], ['label' => 'Role', 'value' => 'Captain']],
                [['year' => (string) (now()->year - 1), 'title' => 'Singles semi-finalist', 'detail' => ''], ['year' => (string) now()->year, 'title' => 'Doubles champion', 'detail' => 'Unbeaten through the championship']], false],
            ['Usman Tariq (Demo)', 'talent', 'Cricket', $institutes[0], 'Islamabad Urban', 'hssc', 'Left-arm spinner with 18 wickets in his first college season',
                "Usman joined the college team as a reserve and earned his place with consistent spells in the league stage.",
                [['label' => 'Wickets', 'value' => '18'], ['label' => 'Economy', 'value' => '4.1'], ['label' => 'Matches', 'value' => '7']],
                [['year' => (string) now()->year, 'title' => 'College debut', 'detail' => 'Took 3 wickets on debut'], ['year' => (string) now()->year, 'title' => 'Player of the match', 'detail' => 'League stage, round 4']], false],
            ['Zainab Ali (Demo)', 'talent', 'Table Tennis', $institutes[2], 'Rawalpindi', 'ssc', 'Class 8 player already competing with senior students',
                "Zainab practises after school at her school's single table and has reached two regional quarter-finals.",
                [['label' => 'Age group', 'value' => 'U-14'], ['label' => 'Quarter-finals', 'value' => '2']],
                [['year' => (string) now()->year, 'title' => 'Regional quarter-finalist', 'detail' => 'Youngest player in the draw']], false],
        ];
        foreach ($athletes as $i => [$name, $cat, $game, $inst, $region, $level, $headline, $story, $stats, $timeline, $featured]) {
            Athlete::create([
                'name' => $name, 'slug' => Str::slug($name), 'category' => $cat, 'game_id' => $games[$game]->id, 'institute_id' => $inst->id,
                'region' => $region, 'level' => $level, 'headline' => $headline, 'story' => $story, 'stats' => $stats, 'timeline' => $timeline,
                'consent_confirmed' => true, 'is_featured' => $featured, 'is_published' => true, 'sort_order' => $i,
            ]);
        }

        // ---- Support chat sample -----------------------------------------
        $chat = SupportChat::create(['token' => (string) Str::uuid(), 'name' => 'Visitor (Demo)', 'visitor_type' => 'student', 'last_message_at' => now()->subMinutes(20)]);
        $chat->messages()->create(['sender' => 'visitor', 'body' => 'Assalam o Alaikum, can students register for the football trials directly or only through the school? (Demo message)']);

        $this->command?->info('Demo data created. Password for all demo accounts: '.self::PASSWORD);
        $this->command?->table(['Role', 'Username', 'Email'], [
            ['Super Admin', 'superadmin', 'superadmin@demo.test'],
            ['FBISE Admin', 'admin', 'admin@demo.test'],
            ['Institute (college, boys)', 'institute1', 'institute1@demo.test'],
            ['Institute (college, girls)', 'institute2', 'institute2@demo.test'],
            ['Institute (school, co-ed)', 'institute3', 'institute3@demo.test'],
            ['Institute (pending approval)', 'institute5', 'institute5@demo.test'],
        ]);
    }
}
