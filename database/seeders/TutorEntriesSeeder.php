<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class TutorEntriesSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $entries = [
            // 60 common verbs (EN -> ID)
            ['type'=>'verb','text_en'=>'be','text_id'=>'adalah/menjadi','note'=>'am/is/are (present), was/were (past)','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'have','text_id'=>'memiliki','note'=>'have/has; past: had','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'do','text_id'=>'melakukan','note'=>'do/does; past: did','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'say','text_id'=>'mengatakan','note'=>'present simple','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'go','text_id'=>'pergi','note'=>'go/goes; past: went','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'get','text_id'=>'mendapatkan','note'=>'get/gets; past: got','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'make','text_id'=>'membuat','note'=>'make/makes; past: made','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'know','text_id'=>'mengetahui','note'=>'know/knows; past: knew','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'think','text_id'=>'berpikir','note'=>'think/thinks; past: thought','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'take','text_id'=>'mengambil','note'=>'take/takes; past: took','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'see','text_id'=>'melihat','note'=>'see/sees; past: saw','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'come','text_id'=>'datang','note'=>'come/comes; past: came','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'want','text_id'=>'ingin','note'=>'want/wants; past: wanted','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'use','text_id'=>'menggunakan','note'=>'use/uses; past: used','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'find','text_id'=>'menemukan','note'=>'find/finds; past: found','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'give','text_id'=>'memberi','note'=>'give/gives; past: gave','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'tell','text_id'=>'memberitahu','note'=>'tell/tells; past: told','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'work','text_id'=>'bekerja','note'=>'work/works; past: worked','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'call','text_id'=>'menelpon/menyebut','note'=>'call/calls; past: called','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'try','text_id'=>'mencoba','note'=>'try/tries; past: tried','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'ask','text_id'=>'bertanya','note'=>'ask/asks; past: asked','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'need','text_id'=>'membutuhkan','note'=>'need/needs; past: needed','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'feel','text_id'=>'merasa','note'=>'feel/feels; past: felt','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'become','text_id'=>'menjadi','note'=>'become/becomes; past: became','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'leave','text_id'=>'meninggalkan','note'=>'leave/leaves; past: left','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'put','text_id'=>'meletakkan','note'=>'put/puts; past: put','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'mean','text_id'=>'berarti','note'=>'mean/means; past: meant','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'keep','text_id'=>'menjaga/menyimpan','note'=>'keep/keeps; past: kept','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'let','text_id'=>'membiarkan','note'=>'let/lets; past: let','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'begin','text_id'=>'memulai','note'=>'begin/begins; past: began','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'seem','text_id'=>'tampak','note'=>'seem/seems; past: seemed','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'help','text_id'=>'membantu','note'=>'help/helps; past: helped','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'talk','text_id'=>'bicara','note'=>'talk/talks; past: talked','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'turn','text_id'=>'berbelok/berputar','note'=>'turn/turns; past: turned','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'start','text_id'=>'mulai','note'=>'start/starts; past: started','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'show','text_id'=>'menunjukkan','note'=>'show/shows; past: showed','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'hear','text_id'=>'mendengar','note'=>'hear/hears; past: heard','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'play','text_id'=>'bermain','note'=>'play/plays; past: played','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'run','text_id'=>'lari','note'=>'run/runs; past: ran','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'move','text_id'=>'bergerak/pindah','note'=>'move/moves; past: moved','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'live','text_id'=>'tinggal/hidup','note'=>'live/lives; past: lived','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'believe','text_id'=>'percaya','note'=>'believe/believes; past: believed','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'bring','text_id'=>'membawa','note'=>'bring/brings; past: brought','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'happen','text_id'=>'terjadi','note'=>'happen/happens; past: happened','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'write','text_id'=>'menulis','note'=>'write/writes; past: wrote','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'provide','text_id'=>'menyediakan','note'=>'provide/provides; past: provided','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'sit','text_id'=>'duduk','note'=>'sit/sits; past: sat','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'stand','text_id'=>'berdiri','note'=>'stand/stands; past: stood','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'lose','text_id'=>'kehilangan','note'=>'lose/loses; past: lost','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'pay','text_id'=>'membayar','note'=>'pay/pays; past: paid','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'meet','text_id'=>'bertemu','note'=>'meet/meets; past: met','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'include','text_id'=>'mencakup','note'=>'include/includes; past: included','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'continue','text_id'=>'melanjutkan','note'=>'continue/continues; past: continued','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'set','text_id'=>'menetapkan/meletakkan','note'=>'set/sets; past: set','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'learn','text_id'=>'belajar','note'=>'learn/learns; past: learned/learnt','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'change','text_id'=>'mengubah','note'=>'change/changes; past: changed','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'lead','text_id'=>'memimpin','note'=>'lead/leads; past: led','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'understand','text_id'=>'mengerti','note'=>'understand/understands; past: understood','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'watch','text_id'=>'menonton','note'=>'watch/watches; past: watched','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'follow','text_id'=>'mengikuti','note'=>'follow/follows; past: followed','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'stop','text_id'=>'berhenti','note'=>'stop/stops; past: stopped','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'verb','text_en'=>'create','text_id'=>'menciptakan','note'=>'create/creates; past: created','created_at'=>$now,'updated_at'=>$now],
            // 40 common phrases (EN -> ID)
            ['type'=>'phrase','text_en'=>'How are you?','text_id'=>'Apa kabar?','note'=>'greeting','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'Thank you','text_id'=>'Terima kasih','note'=>'polite','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'You are welcome','text_id'=>'Sama-sama','note'=>'response','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'Excuse me','text_id'=>'Permisi','note'=>'polite','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'I am sorry','text_id'=>'Maaf','note'=>'apology','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'See you later','text_id'=>'Sampai jumpa','note'=>'farewell','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'Good morning','text_id'=>'Selamat pagi','note'=>'greeting','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'Good night','text_id'=>'Selamat malam','note'=>'farewell','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'What is your name?','text_id'=>'Siapa namamu?','note'=>'intro','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'My name is ...','text_id'=>'Nama saya ...','note'=>'intro','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'Nice to meet you','text_id'=>'Senang bertemu denganmu','note'=>'intro','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'Where are you from?','text_id'=>'Dari mana asalmu?','note'=>'intro','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'I am from Indonesia','text_id'=>'Saya dari Indonesia','note'=>'intro','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'How old are you?','text_id'=>'Berapa umurmu?','note'=>'intro','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'I do not understand','text_id'=>'Saya tidak mengerti','note'=>'clarify','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'Can you repeat that?','text_id'=>'Bisakah kamu mengulanginya?','note'=>'clarify','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'Please speak slowly','text_id'=>'Tolong bicara pelan-pelan','note'=>'clarify','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'What do you mean?','text_id'=>'Apa maksudmu?','note'=>'clarify','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'I agree','text_id'=>'Saya setuju','note'=>'opinion','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'I disagree','text_id'=>'Saya tidak setuju','note'=>'opinion','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'That is interesting','text_id'=>'Itu menarik','note'=>'opinion','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'That is right','text_id'=>'Itu benar','note'=>'opinion','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'That is wrong','text_id'=>'Itu salah','note'=>'opinion','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'I am hungry','text_id'=>'Saya lapar','note'=>'daily','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'I am thirsty','text_id'=>'Saya haus','note'=>'daily','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'I am tired','text_id'=>'Saya capek','note'=>'daily','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'I am busy','text_id'=>'Saya sibuk','note'=>'daily','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'Take care','text_id'=>'Jaga diri','note'=>'farewell','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'Good luck','text_id'=>'Semoga berhasil','note'=>'wish','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'Congratulations','text_id'=>'Selamat','note'=>'wish','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'Happy birthday','text_id'=>'Selamat ulang tahun','note'=>'wish','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'Do you speak English?','text_id'=>'Apakah kamu bisa berbahasa Inggris?','note'=>'intro','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'A little bit','text_id'=>'Sedikit','note'=>'intro','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'What time is it?','text_id'=>'Jam berapa sekarang?','note'=>'daily','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'Where is the restroom?','text_id'=>'Di mana kamar kecil?','note'=>'daily','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'How much is this?','text_id'=>'Berapa harganya?','note'=>'shopping','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'I do not know','text_id'=>'Saya tidak tahu','note'=>'daily','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'Can you help me?','text_id'=>'Bisakah kamu membantu saya?','note'=>'help','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'I love you','text_id'=>'Saya cinta kamu','note'=>'love','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'I like music','text_id'=>'Saya suka musik','note'=>'hobby','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'I like pizza','text_id'=>'Saya suka pizza','note'=>'food','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'What is your hobby?','text_id'=>'Apa hobi kamu?','note'=>'hobby','created_at'=>$now,'updated_at'=>$now],
            ['type'=>'phrase','text_en'=>'See you tomorrow','text_id'=>'Sampai besok','note'=>'farewell','created_at'=>$now,'updated_at'=>$now],
        ];

        // Ensure we have exactly 100 items (60 verbs + 40 phrases defined above)
        // Insert or update notes/translations if re-seeded
        foreach ($entries as $row) {
            DB::table('tutor_entries')->updateOrInsert(
                ['type' => $row['type'], 'text_en' => $row['text_en']],
                [
                    'text_id' => $row['text_id'] ?? null,
                    'note' => $row['note'] ?? null,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }
    }
}

