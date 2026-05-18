<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\Category;
use App\Models\Author;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title'       => 'Buscan reformar ley estatal para reubicar ladrilleras que afectan salud de vecinos',
                'excerpt'     => 'Vecinos de la zona sur exigen que las ladrilleras sean trasladadas fuera de zonas habitacionales por el daño a la salud que generan.',
                'content'     => "Habitantes de colonias del sur de la ciudad han elevado su voz ante las autoridades municipales y estatales para exigir la reubicación de ladrilleras que operan a escasos metros de sus hogares.\n\nLa quema de materiales en estas instalaciones produce humo negro que, según estudios de la UACJ, contiene partículas PM2.5 en niveles que superan los límites establecidos por la Organización Mundial de la Salud.\n\n\"Mis hijos tienen problemas respiratorios desde hace dos años. Los médicos ya nos dijeron que es por la contaminación\", relató una vecina que prefirió guardar el anonimato.\n\nDiputados de la Comisión de Salud del Congreso del Estado analizan una reforma a la Ley de Protección Ambiental para establecer zonas de exclusión industrial alrededor de áreas habitacionales.",
                'category'    => 'Gobierno',
                'author'      => 'Redacción',
                'is_featured' => true,
                'is_breaking' => true,
                'views'       => 1240,
            ],
            [
                'title'       => 'Ampliación de avenida De las Torres, obra inaugurada sin garantizar accesibilidad',
                'excerpt'     => 'A pesar de la inauguración oficial, habitantes con discapacidad señalan que los nuevos andadores no cuentan con rampas adecuadas.',
                'content'     => "La ampliación de la avenida De las Torres fue inaugurada con bombos y platillos por las autoridades municipales, pero vecinos y organizaciones de personas con discapacidad señalan que la obra tiene graves deficiencias en materia de accesibilidad universal.\n\nLas banquetas ampliadas no cuentan con rampas en la mayoría de las esquinas, y los nuevos semáforos instalados no tienen señales sonoras para personas con discapacidad visual.\n\n\"Nos dijeron que iba a ser la avenida más moderna de Juárez, pero para nosotros sigue siendo una barrera\", expresó el presidente de una asociación de personas con movilidad reducida.",
                'category'    => 'Investigaciones',
                'author'      => 'Abraham Rubio',
                'is_featured' => false,
                'is_breaking' => true,
                'views'       => 987,
            ],
            [
                'title'       => 'Solo un camión por cada 300 usuarios: la crisis del transporte público en Juárez',
                'excerpt'     => 'Un estudio ciudadano revela que la frecuencia del transporte público en la ciudad es hasta tres veces menor a lo que marca la norma.',
                'content'     => "Un análisis realizado por el Colectivo Ciudadano de Movilidad Urbana revela que en las rutas más concurridas de la ciudad existe una relación de un autobús por cada 300 usuarios en hora pico, cuando el estándar recomendado es de uno por cada 100 pasajeros.\n\nLa investigación, realizada durante cuatro semanas en 12 rutas del sistema convencional, también encontró que el 67% de las unidades tiene más de 15 años de antigüedad y no cumple con las normas de emisiones.\n\n\"La gente espera hasta 45 minutos un camión en algunas zonas. Eso no es servicio público, es abandono\", señaló Jonathan Álvarez, uno de los investigadores del colectivo.",
                'category'    => 'Comunidades',
                'author'      => 'Jonathan Álvarez',
                'is_featured' => false,
                'is_breaking' => false,
                'views'       => 2341,
            ],
            [
                'title'       => 'Madres buscadoras exigen justicia y ser reconocidas como defensoras de derechos humanos',
                'excerpt'     => 'El colectivo presentó ante la CEDH una queja formal por la falta de apoyo institucional en la búsqueda de sus hijos desaparecidos.',
                'content'     => "Integrantes del colectivo de madres buscadoras de Juárez se congregaron frente a las instalaciones de la Comisión Estatal de Derechos Humanos para exigir que el Estado les reconozca formalmente como defensoras de derechos humanos y les brinde protección y recursos para continuar su labor.\n\nEl grupo ha localizado los restos de más de 40 personas en los últimos tres años, trabajando sin apoyo oficial y poniendo en riesgo su propia seguridad.\n\n\"Hacemos el trabajo que el gobierno no hace. Lo mínimo que pedimos es que nos protejan y nos apoyen\", dijo una de las voceras del colectivo.",
                'category'    => 'Sociedad',
                'author'      => 'La Verdad',
                'is_featured' => false,
                'is_breaking' => false,
                'views'       => 3102,
            ],
            [
                'title'       => 'Presentarán informe Así Estamos Juárez 2026',
                'excerpt'     => 'El documento analiza indicadores de desarrollo social, económico y ambiental de la ciudad durante el último año.',
                'content'     => "La organización civil Así Estamos Juárez presentará el próximo viernes su informe anual sobre el estado que guarda la ciudad en materia de desarrollo humano, economía, medioambiente, seguridad y participación ciudadana.\n\nEl documento, elaborado por un equipo de investigadores independientes, analiza más de 80 indicadores y compara los resultados con ediciones anteriores para identificar tendencias y retrocesos.\n\nEl evento es abierto al público y se realizará en el auditorio de la UACJ campus UIEP a las 17:00 horas.",
                'category'    => 'Sociedad',
                'author'      => 'Redacción',
                'is_featured' => false,
                'is_breaking' => false,
                'views'       => 456,
            ],
            [
                'title'       => 'El juego de la justicia: cómo el sistema judicial alarga los casos de feminicidio',
                'excerpt'     => 'Una investigación periodística revela los mecanismos legales que familias de víctimas denuncian como "estrategias de dilación" en los juzgados.',
                'content'     => "Durante seis meses, YoCiudadano revisó 34 expedientes de feminicidio en el estado y entrevistó a 18 familias de víctimas, abogadas y activistas. Lo que encontramos fue un patrón sistemático de dilaciones procesales que mantienen en libertad a los presuntos responsables por años.\n\nEntre los mecanismos identificados: solicitudes de reposición de actuaciones, amparos contra medidas cautelares y argumentos de incompetencia jurisdiccional que obligan a reiniciar procesos desde cero.\n\n\"Mi hija fue asesinada hace cuatro años y el hombre que la mató sigue libre por tecnicismos. La ley está diseñada para protegerlos a ellos, no a nosotras\", denunció una madre.",
                'category'    => 'Investigaciones',
                'author'      => 'La Verdad',
                'is_featured' => true,
                'is_breaking' => false,
                'views'       => 5678,
            ],
            [
                'title'       => 'Vecinas esperan un año para que el municipio repare baches en su colonia',
                'excerpt'     => 'La colonia Postal lleva 14 meses con el mismo tramo de calle sin reparar, pese a múltiples reportes ciudadanos.',
                'content'     => "Hace 14 meses, vecinas de la colonia Postal reportaron por primera vez los baches que dañan sus vehículos y representan un peligro para peatones. Hasta hoy, el municipio no ha dado respuesta efectiva.\n\nLos reportes fueron realizados a través de la app municipal, por llamada telefónica al 072 y mediante oficios entregados directamente en las oficinas de Servicios Públicos Municipales. En todos los casos, la respuesta fue que el reporte \"está en proceso\".\n\nLas vecinas decidieron organizarse y presentar una queja formal ante la Contraloría Municipal, acompañadas por la organización Ciudadanos en Red.",
                'category'    => 'Comunidades',
                'author'      => 'Redacción',
                'is_featured' => false,
                'is_breaking' => false,
                'views'       => 789,
            ],
            [
                'title'       => 'Reúnen a generaciones de liderazgos del seminario Transforma para impulsar una agenda comunitaria',
                'excerpt'     => 'Egresados del programa se reunieron para articular una agenda ciudadana común de cara a las elecciones municipales.',
                'content'     => "Más de 80 líderes comunitarios egresados del seminario Transforma, en distintas generaciones desde 2018, se reunieron en un encuentro intergeneracional para trazar una agenda ciudadana común.\n\nEl encuentro, realizado en el Centro Cultural Paso del Norte, sirvió para identificar las principales demandas ciudadanas en materia de seguridad, movilidad, medio ambiente y participación política.\n\nEl resultado fue un documento de posicionamiento ciudadano que será presentado ante los candidatos a la presidencia municipal en el próximo ciclo electoral.",
                'category'    => 'Comunidades',
                'author'      => 'Abraham Rubio',
                'is_featured' => false,
                'is_breaking' => false,
                'views'       => 312,
            ],
        ];

        $categoryMap = Category::pluck('id', 'name');
        $authorMap   = Author::pluck('id', 'name');

        foreach ($articles as $i => $data) {
            Article::create([
                'title'        => $data['title'],
                'slug'         => Str::slug($data['title']),
                'excerpt'      => $data['excerpt'],
                'content'      => $data['content'],
                'is_featured'  => $data['is_featured'],
                'is_breaking'  => $data['is_breaking'],
                'status'       => 'published',
                'views'        => $data['views'],
                'category_id'  => $categoryMap[$data['category']],
                'author_id'    => $authorMap[$data['author']],
                'published_at' => now()->subDays($i * 3),
            ]);
        }
    }
}
