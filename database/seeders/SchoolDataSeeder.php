<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Course;
use App\Models\Grade;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class SchoolDataSeeder extends Seeder
{
    public function run()
    {
        $hash = Hash::make('password');

        echo "🚀 Démarrage de la création des données...\n\n";

        echo "📋 Création des utilisateurs...\n";

        $admin = User::firstOrCreate(
            ['email' => 'admin@ecole.ma'],
            ['name' => 'EL HAJLI Ghita', 'password' => $hash, 'role' => 'admin', 'is_approved' => true]
        );
        echo "  ✅ Admin créé (ID: {$admin->id})\n";

        // Enseignants
        $teacher1 = User::firstOrCreate(
            ['email' => 'fatima.benali@ecole.ma'],
            ['name' => 'Fatima Zahra Benali', 'password' => $hash, 'role' => 'teacher', 'is_approved' => true]
        );
        $teacher2 = User::firstOrCreate(
            ['email' => 'ahmed.mansouri@ecole.ma'],
            ['name' => 'Ahmed Mansouri', 'password' => $hash, 'role' => 'teacher', 'is_approved' => true]
        );
        $teacher3 = User::firstOrCreate(
            ['email' => 'khadija.alami@ecole.ma'],
            ['name' => 'Khadija Alami', 'password' => $hash, 'role' => 'teacher', 'is_approved' => true]
        );
        echo "  ✅ 3 Enseignants créés\n";

        // Parents
        $parent1 = User::firstOrCreate(
            ['email' => 'hassan.idrissi@gmail.com'],
            ['name' => 'Hassan Idrissi', 'password' => $hash, 'role' => 'parent', 'is_approved' => true]
        );
        $parent2 = User::firstOrCreate(
            ['email' => 'mariem.tazi@gmail.com'],
            ['name' => 'Mariem Tazi', 'password' => $hash, 'role' => 'parent', 'is_approved' => true]
        );
        $parent3 = User::firstOrCreate(
            ['email' => 'omar.fassi@gmail.com'],
            ['name' => 'Omar Fassi', 'password' => $hash, 'role' => 'parent', 'is_approved' => true]
        );
        echo "  ✅ 3 Parents créés\n";

        // Étudiants
        $student1 = User::firstOrCreate(
            ['email' => 'youssef.idrissi@student.ma'],
            ['name' => 'Youssef Idrissi', 'password' => $hash, 'role' => 'student', 'parent_id' => $parent1->id, 'is_approved' => true]
        );
        $student2 = User::firstOrCreate(
            ['email' => 'salma.idrissi@student.ma'],
            ['name' => 'Salma Idrissi', 'password' => $hash, 'role' => 'student', 'parent_id' => $parent1->id, 'is_approved' => true]
        );
        $student3 = User::firstOrCreate(
            ['email' => 'amine.tazi@student.ma'],
            ['name' => 'Amine Tazi', 'password' => $hash, 'role' => 'student', 'parent_id' => $parent2->id, 'is_approved' => true]
        );
        $student4 = User::firstOrCreate(
            ['email' => 'imane.fassi@student.ma'],
            ['name' => 'Imane Fassi', 'password' => $hash, 'role' => 'student', 'parent_id' => $parent3->id, 'is_approved' => true]
        );
        $student5 = User::firstOrCreate(
            ['email' => 'mehdi.benali@student.ma'],
            ['name' => 'Mehdi Benali', 'password' => $hash, 'role' => 'student', 'is_approved' => true]
        );
        $student6 = User::firstOrCreate(
            ['email' => 'nour.elhouda@student.ma'],
            ['name' => 'Nour El Houda', 'password' => $hash, 'role' => 'student', 'is_approved' => true]
        );
        echo "  ✅ 6 Étudiants créés\n";

        echo "\n📚 Création des cours...\n";

        $course1 = Course::firstOrCreate(
            ['name' => 'Mathématiques'],
            ['description' => 'Algèbre, Analyse et Géométrie', 'teacher_id' => $teacher1->id]
        );
        $course2 = Course::firstOrCreate(
            ['name' => 'Physique-Chimie'],
            ['description' => 'Mécanique, Électricité et Chimie', 'teacher_id' => $teacher2->id]
        );
        $course3 = Course::firstOrCreate(
            ['name' => 'Français'],
            ['description' => 'Langue française et Littérature', 'teacher_id' => $teacher3->id]
        );
        $course4 = Course::firstOrCreate(
            ['name' => 'Arabe'],
            ['description' => 'Langue arabe et Grammaire', 'teacher_id' => $teacher1->id]
        );
        $course5 = Course::firstOrCreate(
            ['name' => 'Anglais'],
            ['description' => 'Langue anglaise et Communication', 'teacher_id' => $teacher2->id]
        );
        $course6 = Course::firstOrCreate(
            ['name' => 'Histoire-Géographie'],
            ['description' => 'Histoire du Maroc et Géographie', 'teacher_id' => $teacher3->id]
        );
        $course7 = Course::firstOrCreate(
            ['name' => 'Informatique'],
            ['description' => 'Bureautique et Programmation', 'teacher_id' => $teacher1->id]
        );
        $course8 = Course::firstOrCreate(
            ['name' => 'SVT'],
            ['description' => 'Sciences de la Vie et de la Terre', 'teacher_id' => $teacher2->id]
        );
        echo "  ✅ 8 Cours créés\n";

        echo "\n🎓 Inscription des étudiants...\n";

        $enrollments = [
            [$student1->id, $course1->id], [$student1->id, $course2->id], [$student1->id, $course3->id], [$student1->id, $course5->id],
            [$student2->id, $course1->id], [$student2->id, $course3->id], [$student2->id, $course4->id], [$student2->id, $course6->id],
            [$student3->id, $course1->id], [$student3->id, $course2->id], [$student3->id, $course5->id], [$student3->id, $course7->id],
            [$student4->id, $course3->id], [$student4->id, $course4->id], [$student4->id, $course6->id], [$student4->id, $course8->id],
            [$student5->id, $course1->id], [$student5->id, $course2->id], [$student5->id, $course7->id], [$student5->id, $course8->id],
            [$student6->id, $course1->id], [$student6->id, $course3->id], [$student6->id, $course5->id], [$student6->id, $course8->id],
        ];

        foreach ($enrollments as $enrollment) {
            DB::table('course_student')->updateOrInsert(
                ['student_id' => $enrollment[0], 'course_id' => $enrollment[1]],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }
        echo "  ✅ 24 Inscriptions créées\n";

        echo "\n📊 Création des notes...\n";

        $grades = [
            [$course1->id, $student1->id, 16.50, 'Très bon travail!'],
            [$course2->id, $student1->id, 14.00, 'Bon résultat'],
            [$course3->id, $student1->id, 17.25, 'Excellente expression'],
            [$course5->id, $student1->id, 15.00, 'Bon niveau'],
            [$course1->id, $student2->id, 18.00, 'Félicitations!'],
            [$course3->id, $student2->id, 16.75, 'Très bonne compréhension'],
            [$course4->id, $student2->id, 19.00, 'Excellent en arabe!'],
            [$course6->id, $student2->id, 15.50, 'Bon travail'],
            [$course1->id, $student3->id, 13.50, 'Doit réviser'],
            [$course2->id, $student3->id, 12.00, 'Attention aux erreurs'],
            [$course5->id, $student3->id, 14.50, 'Bon progrès'],
            [$course7->id, $student3->id, 16.00, 'Très bon en programmation'],
            [$course3->id, $student4->id, 17.50, 'Excellente dissertation'],
            [$course4->id, $student4->id, 18.25, 'Très bonne grammaire'],
            [$course6->id, $student4->id, 16.00, 'Bon exposé'],
            [$course8->id, $student4->id, 15.75, 'Bon travail'],
            [$course1->id, $student5->id, 11.00, 'Doit faire plus d efforts'],
            [$course2->id, $student5->id, 10.50, 'Nécessite soutien'],
            [$course7->id, $student5->id, 14.00, 'Bon en bureautique'],
            [$course8->id, $student5->id, 13.50, 'Peut mieux faire'],
            [$course1->id, $student6->id, 15.00, 'Bon travail général'],
            [$course3->id, $student6->id, 16.50, 'Très bonne participation'],
            [$course5->id, $student6->id, 14.00, 'Progrès satisfaisants'],
            [$course8->id, $student6->id, 17.00, 'Excellente compréhension'],
        ];

        foreach ($grades as $grade) {
            Grade::updateOrCreate(
                ['course_id' => $grade[0], 'student_id' => $grade[1]],
                ['score' => $grade[2], 'comment' => $grade[3]]
            );
        }
        echo "  ✅ 24 Notes créées\n";

        echo "\n" . str_repeat("=", 50) . "\n";
        echo "📊 RÉCAPITULATIF FINAL\n";
        echo str_repeat("=", 50) . "\n";
        echo "Utilisateurs : " . User::count() . "\n";
        echo "  - Admins : " . User::where('role', 'admin')->count() . "\n";
        echo "  - Enseignants : " . User::where('role', 'teacher')->count() . "\n";
        echo "  - Parents : " . User::where('role', 'parent')->count() . "\n";
        echo "  - Étudiants : " . User::where('role', 'student')->count() . "\n";
        echo "Cours : " . Course::count() . "\n";
        echo "Inscriptions : " . DB::table('course_student')->count() . "\n";
        echo "Notes : " . Grade::count() . "\n";
        echo str_repeat("=", 50) . "\n";
        echo "✅ TERMINÉ AVEC SUCCÈS !\n\n";
    }
}