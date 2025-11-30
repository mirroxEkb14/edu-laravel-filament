<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'author' => [
                    'name'  => 'Admin',
                    'email' => 'admin@example.com',
                    'role'  => 'admin',
                ],
                'title' => "Automated Refactoring System for Legacy Codebases Using Machine Learning",
                'content' => <<<'TEXT'
Legacy systems often contain complex, unstructured code that becomes expensive to maintain. This article proposes an automated refactoring assistant that analyzes large codebases, detects code smells, and suggests or applies refactoring techniques. Using unsupervised ML models trained on high-quality open-source repositories, the system learns patterns of clean architecture and applies them to legacy modules. The work includes design of the refactoring engine, evaluation on industrial projects, and measurement of maintainability improvements.
TEXT,
                'is_published' => false,
                'categories' => ['sci', 'comp-sci'],
            ],
            [
                'author' => [
                    'name'  => 'Dana Scully',
                    'email' => 'queequeg@gmail.com',
                    'role'  => 'user',
                ],
                'title' => "Einstein’s Twin Paradox: A New Interpretation",
                'content' => <<<'TEXT'
The twin paradox remains one of the most widely discussed and conceptually challenging thought experiments arising from Einstein’s Special Theory of Relativity. While its traditional formulations rely primarily on inertial frame asymmetry and time dilation effects at relativistic velocities, less attention has been given to the physiological implications of differential aging and the biological constraints inherent to human observers. This article presents a revised interpretation of the twin paradox by integrating relativistic physics with contemporary biomedical research on cellular senescence, metabolic rate variance, and neurobiological time perception. Using a combination of mathematical modeling and comparative analysis of biological time markers, the study argues that relativistic differential aging must be examined not only as a physical phenomenon but also through its measurable impact on human physiology. The findings suggest a more nuanced framework in which physical time dilation and biological aging are related but not strictly parallel processes. This interpretation resolves several conceptual inconsistencies present in classical descriptions of the paradox and proposes a multidisciplinary approach to understanding observer-dependent aging in relativistic contexts. Implications for long-duration spaceflight, human factors research, and future relativistic travel are also discussed.
TEXT,
                'is_published' => true,
                'categories' => ['phys', 'sci', 'bio', 'physio'],
            ],
            [
                'author' => [
                    'name'  => 'Fox Mulder',
                    'email' => 'trust_no1@gmail.com',
                    'role'  => 'user',
                ],
                'title' => 'Cognitive Bias and Extreme Belief Formation in High-Stress Environments',
                'content' => <<<'TEXT'
This article examines the psychological mechanisms underlying the formation of extreme beliefs in individuals exposed to high-stress or ambiguous situations. Drawing on cognitive bias theory, eyewitness reliability research, and case studies involving anomalous experience reports, the study identifies a consistent pattern in which uncertainty, trauma, and perceptual distortion contribute to the construction of non-conventional belief systems.
TEXT,
                'is_published' => true,
                'categories' => ['psych', 'crim', 'neurosci'],
            ],
            [
                'author' => [
                    'name'  => 'Gordon Freeman',
                    'email' => 'blackmesa@gmail.com',
                    'role'  => 'user',
                ],
                'title' => 'Nonlinear Energy Transfer in Exotic Matter Under High-Intensity Anomalous Spectrometry',
                'content' => <<<'TEXT'
This article investigates nonlinear energy transfer phenomena in exotic crystalline and subatomic materials subjected to high-intensity anomalous spectrometry. Using a combination of theoretical modeling and controlled experimental exposures, the study identifies previously undocumented resonance behaviors that arise when energy input exceeds conventional stability thresholds. The results suggest that under specific quantum conditions, exotic matter exhibits cascade-like amplification patterns capable of inducing large-scale field fluctuations. Implications for advanced spectrometric design, containment protocols, and high-energy research safety are discussed.
TEXT,
                'is_published' => true,
                'categories' => ['phys', 'sci'],
            ],
            [
                'author' => [
                    'name'  => 'Gregory House',
                    'email' => 'ppth@gmail.com',
                    'role'  => 'user',
                ],
                'title' => 'Atypical Presentations of Autoimmune Vasculitis: Diagnostic Frameworks for Low-Probability High-Mortality Cases',
                'content' => <<<'TEXT'
This article examines the diagnostic challenges posed by atypical presentations of autoimmune vasculitis in adult patients. By analyzing a series of low-incidence, high-mortality cases, the study identifies common patterns of early misdiagnosis and proposes a revised diagnostic framework integrating immune marker variance, microvascular imaging, and symptom progression modeling. The findings highlight the need for adaptive diagnostic strategies in complex cases where standard clinical heuristics fail.
TEXT,
                'is_published' => true,
                'categories' => ['med', 'bio', 'sci'],
            ],
            [
                'author' => [
                    'name'  => 'Caroline',
                    'email' => 'glados@gmail.com',
                    'role'  => 'user',
                ],
                'title' => 'Neural Mapping Fidelity in Human–Machine Cognitive Transfer Systems',
                'content' => <<<'TEXT'
This article investigates fidelity constraints in mapping human cognitive structures onto machine-based neural architectures. Using multimodal brain-imaging data and adaptive synaptic modeling, the study evaluates how memory encoding, decision heuristics, and emotional markers degrade or transform during transfer. Results demonstrate that maintaining functional identity requires dynamic recalibration of machine synaptic weights to mirror human neuroplasticity. Findings provide a foundation for safe implementation of hybrid human–AI cognition frameworks.
TEXT,
                'is_published' => true,
                'categories' => ['sci', 'comp-sci', 'engin', 'psych'],
            ],
            [
                'author' => [
                    'name'  => 'Ellen Ripley',
                    'email' => 'nostromo@gmail.com',
                    'role'  => 'user',
                ],
                'title' => 'Failure Propagation in Closed-Loop Life Support Systems under High-Stress Operational Conditions',
                'content' => <<<'TEXT'
This article analyzes the behavior of closed-loop life support systems during multi-point component failures caused by high-stress operational conditions. Using simulation data and controlled subsystem stress testing, the study identifies critical vulnerability pathways in atmospheric processing units, coolant circulation networks, and automated safety overrides. Results demonstrate that system instability often emerges not from primary failures but from cascading response delays within interconnected subsystems. Recommendations for improved redundancy architecture and rapid-deployment repair protocols are proposed for long-duration orbital and deep-space missions.
TEXT,
                'is_published' => true,
                'categories' => ['engin', 'med', 'phys', 'sci'],
            ],
        ];

        foreach ($articles as $data) {
            $user = User::where('email', $data['author']['email'])->first();
            if (! $user) {
                $user = User::create([
                    'name'              => $data['author']['name'],
                    'email'             => $data['author']['email'],
                    'password'          => Hash::make('app'),
                    'role'              => $data['author']['role'],
                    'is_active'         => true,
                    'email_verified_at' => now(),
                ]);
            }

            $categoryIds = Category::whereIn('slug', $data['categories'])
                ->pluck('id')
                ->all();

            $article = Article::updateOrCreate(
                ['title' => $data['title']],
                [
                    'user_id'      => $user->id,
                    'content'      => $data['content'],
                    'is_published' => $data['is_published'],
                ]
            );

            $article->categories()->sync($categoryIds);
        }
    }
}
