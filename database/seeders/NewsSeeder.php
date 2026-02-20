<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        News::create([
            'title' => [
                'es' => 'GPT-5: ¿Qué podemos esperar del próximo gran modelo de OpenAI?',
                'en' => 'GPT-5: What can we expect from OpenAI\'s next big model?',
                'pt' => 'GPT-5: O que podemos esperar do próximo grande modelo da OpenAI?',
            ],
            'content' => [
                'es' => '<p>Se rumorea que el próximo modelo de lenguaje de OpenAI superará significativamente las capacidades de GPT-4 en razonamiento y resolución de problemas.</p>',
                'en' => '<p>OpenAI\'s next language model is rumored to significantly surpass GPT-4\'s capabilities in reasoning and problem-solving.</p>',
                'pt' => '<p>Rumores indicam que o próximo modelo de linguagem da OpenAI superará significativamente as capacidades do GPT-4 em raciocínio e resolução de problemas.</p>',
            ],
            'author' => 'Sam Altman',
            'published_at' => now(),
        ]);

        News::create([
            'title' => [
                'es' => 'La IA y el futuro del desarrollo de software',
                'en' => 'AI and the future of software development',
                'pt' => 'A IA e o futuro do desenvolvimento de software',
            ],
            'content' => [
                'es' => '<p>Las herramientas de IA generativa están cambiando la forma en que los programadores escriben y mantienen el código en 2026.</p>',
                'en' => '<p>Generative AI tools are changing the way programmers write and maintain code in 2026.</p>',
                'pt' => '<p>As ferramentas de IA generativa estão mudando a forma como os programadores escrevem e mantêm o código em 2026.</p>',
            ],
            'author' => 'Dev Guru',
            'published_at' => now()->subDay(),
        ]);
    }
}
