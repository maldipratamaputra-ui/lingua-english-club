<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $teacher = User::updateOrCreate(
            ['email'=>'guru@gmail.com'],
            [
                'name'=>'Guru LINGUA',
                'password'=>Hash::make('Guru12345!'),
                'role'=>'guru',
            ]
        );
        $materials = [
            ['title'=>'Simple Present Tense','category'=>'Grammar','summary'=>'Memahami pola kalimat untuk kebiasaan, fakta, dan kegiatan sehari-hari.','content'=>"Simple Present Tense digunakan untuk kebiasaan, fakta umum, dan jadwal.\n\nRumus positif: Subject + Verb 1 (s/es) + Object.\nRumus negatif: Subject + do/does + not + Verb 1.\nRumus tanya: Do/Does + Subject + Verb 1?\n\nContoh: She studies English every day. / They do not play football on Monday.\n\nGunakan does untuk he, she, it. Tambahkan -s atau -es pada kata kerja kalimat positif."],
            ['title'=>'Descriptive Text','category'=>'Writing','summary'=>'Belajar menggambarkan orang, tempat, atau benda secara jelas.','content'=>"Descriptive Text bertujuan menjelaskan ciri-ciri orang, tempat, atau benda.\n\nStruktur: Identification (memperkenalkan objek) dan Description (menjelaskan ciri-cirinya).\n\nCiri bahasa: menggunakan Simple Present Tense, adjective, dan kata kerja penghubung seperti is, am, are.\n\nContoh: My school is clean and comfortable. It has a large library and a beautiful garden."],
            ['title'=>'Procedure Text','category'=>'Reading','summary'=>'Mengenali tujuan, bahan, dan langkah-langkah dalam teks prosedur.','content'=>"Procedure Text menjelaskan cara membuat atau melakukan sesuatu.\n\nStruktur: Goal/Title, Materials/Ingredients, dan Steps.\n\nCiri bahasa: imperative sentence (Mix the flour), action verbs, sequence words (first, next, then, finally).\n\nContoh topik: How to Make a Cup of Tea. Steps harus disusun secara runtut."],
            ['title'=>'Expressions of Asking and Giving Opinion','category'=>'Speaking','summary'=>'Menggunakan ungkapan untuk meminta dan memberikan pendapat.','content'=>"Asking opinion: What do you think about...? / What's your opinion? / How do you feel about...?\n\nGiving opinion: I think... / In my opinion... / From my point of view...\n\nAgreeing: I agree with you. / That's a good point.\nDisagreeing politely: I see your point, but... / I respectfully disagree.\n\nContoh: A: What do you think about reading? B: In my opinion, reading improves our knowledge."],
        ];
        foreach ($materials as $material) Material::firstOrCreate(['title'=>$material['title']], [...$material,'level'=>'Kelas XI','created_by'=>$teacher->id]);

        $quiz = Quiz::firstOrCreate(['title'=>'Basic English Quiz'],['description'=>'Latihan dasar materi Bahasa Inggris kelas XI.','duration'=>15,'is_published'=>true,'created_by'=>$teacher->id]);
        if ($quiz->questions()->count() === 0) {
            $questions = [
                ['What is the correct sentence?','She go to school every day.','She goes to school every day.','She going to school every day.','She gone to school every day.','B'],
                ['Which word is an adjective?','Beautiful','Quickly','Run','Happiness','A'],
                ['What is the purpose of a descriptive text?','To explain steps','To describe something','To retell a story','To argue an opinion','B'],
                ['Which expression asks for an opinion?','I completely agree.','In my opinion...','What do you think?','That is correct.','C'],
                ['Choose the correct negative form: He ___ like coffee.','do not','does not','is not','are not','B'],
                ['What comes first in a procedure text?','Steps','Conclusion','Goal','Result','C'],
                ['The past form of "go" is ...','Goed','Gone','Went','Going','C'],
                ['Which is a polite disagreement?','You are wrong.','I see your point, but...','No, never.','That is silly.','B'],
                ['Choose the correct article: She has ___ umbrella.','a','an','the a','some','B'],
                ['"Finally" is commonly used to ...','Start a sequence','Show the last step','Give an opinion','Describe a person','B'],
            ];
            foreach ($questions as [$q,$a,$b,$c,$d,$correct]) $quiz->questions()->create(['question'=>$q,'option_a'=>$a,'option_b'=>$b,'option_c'=>$c,'option_d'=>$d,'correct_answer'=>$correct]);
        }
    }
}
