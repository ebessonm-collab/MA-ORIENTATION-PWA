<?php

namespace Database\Seeders;

use App\Models\Career;
use App\Models\Establishment;
use App\Models\EstablishmentProgram;
use App\Models\Resource;
use App\Models\TrainingProgram;
use Illuminate\Database\Seeder;

class CoteIvoireCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $this->renameLegacyEstablishments();

        $establishments = [];
        foreach ($this->establishments() as $data) {
            $programs = $data['programs'];
            unset($data['programs']);

            $establishment = Establishment::updateOrCreate(
                ['name' => $data['name']],
                $data
            );
            $establishments[$data['acronym'] ?? $data['name']] = $establishment;

            foreach ($programs as $program) {
                EstablishmentProgram::updateOrCreate(
                    [
                        'establishment_id' => $establishment->id,
                        'name' => $program['name'],
                    ],
                    $program
                );
            }
        }

        foreach ($this->trainings() as $training) {
            $acronym = $training['acronym'] ?? null;
            unset($training['acronym']);
            $establishment = $acronym ? ($establishments[$acronym] ?? null) : null;

            TrainingProgram::updateOrCreate(
                ['name' => $training['name']],
                array_merge($training, [
                    'establishment_id' => $establishment?->id,
                    'institution' => $establishment?->name ?? ($training['institution'] ?? null),
                ])
            );
        }

        foreach ($this->careers() as $career) {
            Career::updateOrCreate(['name' => $career['name']], $career);
        }

        foreach ($this->opportunities() as $opportunity) {
            Resource::updateOrCreate(
                ['title' => $opportunity['title']],
                array_merge($opportunity, ['is_published' => true])
            );
        }
    }

    private function renameLegacyEstablishments(): void
    {
        $aliases = [
            'INP-HB (Yamoussoukro)' => 'Institut National Polytechnique Félix Houphouët-Boigny (INP-HB)',
            'Université Félix Houphouët-Boigny' => 'Université Félix Houphouët-Boigny (UFHB)',
            'Université Alassane Ouattara' => 'Université Alassane Ouattara (UAO)',
        ];

        foreach ($aliases as $legacy => $official) {
            $legacyEstablishment = Establishment::where('name', $legacy)->first();
            $officialEstablishment = Establishment::where('name', $official)->first();

            if ($legacyEstablishment && ! $officialEstablishment) {
                $legacyEstablishment->update(['name' => $official]);
            }
        }
    }

    private function establishments(): array
    {
        return [
            $this->school('Université Félix Houphouët-Boigny (UFHB)', 'UFHB', 'Abidjan', 'Lagunes', 'Université publique', 'https://univ-fhb.edu.ci',
                'Plus grande université publique de Côte d\'Ivoire, située à Cocody. Elle regroupe notamment les UFR Sciences Médicales, Sciences Pharmaceutiques et Biologiques, Biosciences, Mathématiques-Informatique, Sciences Économiques et de Gestion, Sciences Juridiques, Criminologie et Sciences Politiques, ainsi que le Pôle scientifique et d\'innovation de Bingerville.',
                [
                    $this->program('Licence Informatique', 'Bac+3', 'Informatique', 12, 'C,D,E', 'Formation LMD en algorithmique, programmation, bases de données et systèmes. Débouchés vers le développement, les réseaux et la poursuite en master.'),
                    $this->program('Doctorat de Médecine', 'Bac+7', 'Santé', 14, 'C,D', 'Cursus médical de l\'UFR Sciences Médicales d\'Abidjan, accessible après un baccalauréat scientifique et une sélection exigeante.'),
                    $this->program('Doctorat de Pharmacie', 'Bac+6', 'Santé', 13.5, 'C,D', 'Formation de l\'UFR Sciences Pharmaceutiques et Biologiques pour les métiers du médicament, de la biologie et de l\'industrie pharmaceutique.'),
                    $this->program('Doctorat d\'Odontostomatologie', 'Bac+6', 'Santé', 13.5, 'C,D', 'Cursus de chirurgie dentaire à l\'UFR d\'Odontostomatologie, orienté vers la santé bucco-dentaire.'),
                    $this->program('Licence Droit', 'Bac+3', 'Droit', 11, 'A1,A2,C,D', 'Parcours en droit privé, droit public et sciences criminelles, base des métiers juridiques et de la fonction publique.'),
                    $this->program('Licence Sciences Économiques et Gestion', 'Bac+3', 'Finance', 11, 'A1,A2,C,D,G2', 'Fondamentaux d\'économie, de gestion, de comptabilité et de management pour les organisations ivoiriennes.'),
                ]
            ),
            $this->school('Université Nangui Abrogoua (UNA)', 'UNA', 'Abidjan', 'Lagunes', 'Université publique', 'https://site.una.edu.ci',
                'Université publique d\'Abobo-Adjamé, historiquement tournée vers les sciences de la nature, l\'environnement, l\'agroalimentaire et les sciences fondamentales. Elle forme des cadres pour l\'agriculture, l\'industrie et la recherche.',
                [
                    $this->program('Licence Sciences de la Nature', 'Bac+3', 'Agronomie', 11, 'C,D', 'Biologie, écologie et sciences de la nature, passerelle vers l\'agronomie, l\'environnement et les masters spécialisés.'),
                    $this->program('Licence Informatique et Sciences du Numérique', 'Bac+3', 'Informatique', 12, 'C,D,E', 'Formation en informatique scientifique, programmation et outils numériques appliqués aux sciences.'),
                    $this->program('Master Agroalimentaire et Nutrition', 'Bac+5', 'Agronomie', 12, 'C,D', 'Spécialisation après licence pour la transformation, la qualité et la sécurité des aliments.'),
                ]
            ),
            $this->school('Université Alassane Ouattara (UAO)', 'UAO', 'Bouaké', 'Gbêkê', 'Université publique', 'https://univ-ao.edu.ci',
                'Université publique de Bouaké, pôle d\'enseignement supérieur du centre de la Côte d\'Ivoire. Elle propose des formations en droit, économie, communication, sciences médicales et sciences sociales.',
                [
                    $this->program('Licence Droit', 'Bac+3', 'Droit', 11, 'A1,A2,C,D', 'Formation juridique généraliste à Bouaké, utile pour le barreau, la magistrature, l\'entreprise et l\'administration.'),
                    $this->program('Licence Économie', 'Bac+3', 'Finance', 11, 'A1,A2,C,D,G2', 'Analyse économique, politiques publiques et outils quantitatifs pour les métiers de l\'économie et de la gestion.'),
                    $this->program('Doctorat de Médecine', 'Bac+7', 'Santé', 14, 'C,D', 'Cursus médical de l\'UAO destiné à former des médecins pour le centre et le nord du pays.'),
                    $this->program('Licence Communication', 'Bac+3', 'Communication', 11, 'A1,A2', 'Médias, communication des organisations et expression écrite, en lien avec les métiers de l\'information.'),
                ]
            ),
            $this->school('Université Jean Lorougnon Guédé (UJLoG)', 'UJLoG', 'Daloa', 'Haut-Sassandra', 'Université publique', 'https://ujlog.edu.ci',
                'Université publique de Daloa, spécialisée dans l\'agroforesterie, l\'environnement, les sciences économiques, les sciences sociales et le droit. Elle est un acteur clé de la formation agricole dans le Centre-Ouest.',
                [
                    $this->program('Licence Agroforesterie', 'Bac+3', 'Agronomie', 11, 'C,D', 'Production végétale, systèmes agroforestiers et gestion durable des plantations de cacao, café et cultures vivrières.'),
                    $this->program('Licence Environnement', 'Bac+3', 'Agronomie', 11, 'C,D', 'Sciences de l\'environnement, gestion des ressources naturelles et développement durable.'),
                    $this->program('Licence Sciences Économiques et de Gestion', 'Bac+3', 'Finance', 11, 'A1,A2,C,D,G2', 'Économie agricole, gestion et entrepreneuriat pour les territoires de production.'),
                ]
            ),
            $this->school('Université Peleforo Gon Coulibaly (UPGC)', 'UPGC', 'Korhogo', 'Poro', 'Université publique', 'https://www.univ-pgc.edu.ci',
                'Université publique de Korhogo, au service du nord de la Côte d\'Ivoire. Elle développe des formations en sciences biologiques, agriculture, lettres, sciences sociales et santé selon les UFR ouvertes.',
                [
                    $this->program('Licence Sciences Biologiques', 'Bac+3', 'Agronomie', 11, 'C,D', 'Biologie végétale et animale, base des métiers agricoles, agro-industriels et de laboratoire.'),
                    $this->program('Licence Lettres Modernes', 'Bac+3', 'Éducation', 10.5, 'A1,A2', 'Langue, littérature et culture, passerelle vers l\'enseignement et la communication.'),
                    $this->program('Licence Géographie', 'Bac+3', 'Éducation', 10.5, 'A1,A2,D', 'Aménagement, territoires et environnement, utile pour l\'enseignement et les collectivités.'),
                ]
            ),
            $this->school('Université de Man (UMan)', 'UMan', 'Man', 'Tonkpi', 'Université publique', 'https://univ-man.edu.ci',
                'Université publique du District des Montagnes. Elle se distingue par les géosciences, les mines, l\'environnement, le tourisme durable et les sciences sociales adaptées à l\'ouest montagneux.',
                [
                    $this->program('Licence Mines et Géologie', 'Bac+3', 'Mines', 12, 'C,D', 'Géologie, prospection et exploitation minière, en lien avec le potentiel minier de l\'ouest ivoirien.'),
                    $this->program('Licence Tourisme Durable et Territoires', 'Bac+3', 'Communication', 11, 'A1,A2,D', 'Conception de produits touristiques et valorisation des territoires du District des Montagnes.'),
                    $this->program('Licence Sciences de la Terre', 'Bac+3', 'Mines', 11.5, 'C,D', 'Cartographie, hydrogéologie et ressources naturelles pour les métiers des géosciences.'),
                ]
            ),
            $this->school('Université Polytechnique de San-Pédro (USP)', 'USP', 'San-Pédro', 'San-Pédro', 'Université publique', 'https://usp.edu.ci',
                'Université publique thématique et polytechnique de San-Pédro, tournée vers l\'économie maritime, le BTP, la logistique, l\'agro-industrie, le tourisme et les sciences de la santé du Sud-Ouest.',
                [
                    $this->program('Licence Génie Civil et BTP', 'Bac+3', 'BTP', 12, 'C,D,E,F', 'Construction, matériaux et chantiers pour les infrastructures portuaires et urbaines du littoral.'),
                    $this->program('Licence Logistique Portuaire et Transport', 'Bac+3', 'Logistique', 11.5, 'C,D,G2', 'Organisation des flux, transit et exploitation portuaire autour du port de San-Pédro.'),
                    $this->program('Licence Sciences de la Mer et Halieutique', 'Bac+3', 'Agronomie', 11, 'C,D', 'Ressources marines, pêche et transformation, en lien avec l\'économie bleue ivoirienne.'),
                ]
            ),
            $this->school('Université de Bondoukou (UBO)', 'UBO', 'Bondoukou', 'Gontougo', 'Université publique', 'https://ubkou.edu.ci',
                'Université publique du nord-est, qui accueille notamment l\'École Nationale Supérieure d\'Architecture et d\'Urbanisme (ENSAU) ainsi que des UFR de langues, sciences sociales et instituts spécialisés.',
                [
                    $this->program('Licence Architecture', 'Bac+3', 'BTP', 12, 'A1,C,D,E', 'Conception architecturale, dessin et culture constructive à l\'ENSAU de Bondoukou.'),
                    $this->program('Licence Architecture d\'Intérieur', 'Bac+3', 'BTP', 11.5, 'A1,A2,C,D', 'Aménagement des espaces intérieurs, design et représentation graphique.'),
                    $this->program('Licence Anglais Administration et TIC', 'Bac+3', 'Communication', 11, 'A1,A2', 'Anglais professionnel combiné à l\'administration et aux outils numériques.'),
                ]
            ),
            $this->school('Université Virtuelle de Côte d\'Ivoire (UVCI)', 'UVCI', 'Abidjan', 'Lagunes', 'Université publique', 'https://uvci.online',
                'Université publique numérique, basée à Cocody Deux-Plateaux, qui propose des licences et masters à distance en informatique, intelligence artificielle, réseaux, communication digitale et management de l\'innovation.',
                [
                    $this->program('Licence Développement d\'Applications et E-Services', 'Bac+3', 'Informatique', 11, 'A1,C,D,E,F', 'Conception d\'applications web et mobiles, bases de données et services numériques, en formation à distance.'),
                    $this->program('Licence Intelligence Artificielle et Robotique', 'Bac+3', 'Informatique', 12, 'C,D,E', 'Fondamentaux de l\'IA, données et robotique pour les métiers émergents du numérique.'),
                    $this->program('Licence Réseaux et Sécurité Informatique', 'Bac+3', 'Informatique', 12, 'C,D,E,F', 'Administration des réseaux, cybersécurité et infrastructures, adaptée aux besoins des entreprises ivoiriennes.'),
                    $this->program('Master Data Science et Intelligence Artificielle', 'Bac+5', 'Informatique', 12, 'C,D,E', 'Poursuite d\'études pour l\'analyse de données, le machine learning et l\'aide à la décision.'),
                ]
            ),
            $this->school('Institut National Polytechnique Félix Houphouët-Boigny (INP-HB)', 'INP-HB', 'Yamoussoukro', 'Yamoussoukro', 'Grande école publique', 'https://inphb.edu.ci',
                'Grande école publique de Yamoussoukro regroupant notamment l\'ESI (informatique), l\'ESA (agronomie), l\'ESTP (travaux publics), l\'ESMG (mines et géologie), l\'ESCAE (commerce et administration) et l\'École préparatoire. L\'admission se fait principalement par concours.',
                [
                    $this->program('Cycle Ingénieur ESI Informatique', 'Bac+5', 'Informatique', 13, 'C,D,E', 'Formation d\'ingénieur en génie logiciel, systèmes d\'information et réseaux à l\'École Supérieure d\'Industrie.'),
                    $this->program('Cycle Ingénieur ESTP Génie Civil', 'Bac+5', 'BTP', 12.5, 'C,D,E', 'Ingénierie des bâtiments, routes, ouvrages d\'art et conduite de projets BTP.'),
                    $this->program('Cycle Ingénieur ESA Agronomie', 'Bac+5', 'Agronomie', 12.5, 'C,D', 'Agronomie tropicale, productions végétales et animales, agro-industrie.'),
                    $this->program('Cycle Ingénieur ESMG Mines et Géologie', 'Bac+5', 'Mines', 13, 'C,D,E', 'Exploration, exploitation minière et géotechnique pour le secteur extractif.'),
                    $this->program('Cycle Ingénieur ESCAE Finance et Management', 'Bac+5', 'Finance', 12.5, 'C,D,G2', 'Management, finance, comptabilité et contrôle de gestion pour les entreprises et institutions.'),
                ]
            ),
            $this->school('École Supérieure Africaine des TIC (ESATIC)', 'ESATIC', 'Abidjan', 'Lagunes', 'Grande école publique', 'https://esatic.ci',
                'Grande école publique des TIC à Treichville. Elle forme des techniciens supérieurs et ingénieurs en informatique, réseaux, télécoms et cybersécurité, principalement par concours après le baccalauréat.',
                [
                    $this->program('Cycle Ingénieur des TIC', 'Bac+5', 'Informatique', 13, 'A1,C,D,E,F', 'Cursus ingénieur en informatique, télécommunications et systèmes d\'information.'),
                    $this->program('Licence Professionnelle Cybersécurité', 'Bac+3', 'Informatique', 12, 'C,D,E,F', 'Sécurité des systèmes, réseaux et données, en lien avec les besoins des opérateurs et administrations.'),
                    $this->program('Diplôme de Technicien Supérieur Réseaux', 'Bac+2', 'Informatique', 11.5, 'C,D,E,F', 'Installation, administration et maintenance des réseaux informatiques et télécoms.'),
                ]
            ),
            $this->school('École Nationale Supérieure de Statistique et d\'Économie Appliquée (ENSEA)', 'ENSEA', 'Abidjan', 'Lagunes', 'Grande école publique', 'https://www.ensea.ed.ci',
                'Grande école publique de Cocody, référence régionale pour la statistique, l\'économie appliquée et la data science. Elle recrute par concours pour les cycles d\'analyste statisticien et d\'ingénieur statisticien économiste.',
                [
                    $this->program('Ingénieur Statisticien Économiste (ISE)', 'Bac+5', 'Statistique', 13.5, 'C,D,E', 'Statistique, économétrie et data science pour les instituts nationaux, banques et organisations internationales.'),
                    $this->program('Analyste Statisticien (AS)', 'Bac+3', 'Statistique', 12.5, 'C,D,E', 'Production et analyse de données statistiques pour les enquêtes, le suivi-évaluation et la gestion.'),
                    $this->program('Master Data Science et Économie Appliquée', 'Bac+5', 'Statistique', 12.5, 'C,D,E', 'Approfondissement en science des données, prévision et évaluation des politiques publiques.'),
                ]
            ),
            $this->school('École Normale Supérieure d\'Abidjan (ENS)', 'ENS', 'Abidjan', 'Lagunes', 'Grande école publique', 'https://ensabidjan.ci',
                'Grande école publique de Cocody chargée de former les professeurs de collège et de lycée, ainsi que des personnels d\'encadrement de l\'éducation nationale. L\'entrée se fait principalement par concours.',
                [
                    $this->program('Professorat de Lycée', 'Bac+5', 'Éducation', 12, 'A1,A2,C,D', 'Formation disciplinaire et pédagogique pour enseigner dans les lycées ivoiriens.'),
                    $this->program('Professorat de Collège', 'Bac+3', 'Éducation', 11, 'A1,A2,C,D', 'Préparation au métier de professeur de collège dans les disciplines d\'enseignement général.'),
                    $this->program('Conseiller d\'Orientation', 'Bac+3', 'Éducation', 11.5, 'A1,A2,C,D', 'Accompagnement des élèves dans leurs choix scolaires et professionnels.'),
                ]
            ),
            $this->school('Institut Pédagogique National de l\'Enseignement Technique et Professionnel (IPNETP)', 'IPNETP', 'Abidjan', 'Lagunes', 'Grande école publique', 'https://ipnetp.ci',
                'Institut public de Cocody qui forme les enseignants et formateurs de l\'enseignement technique et professionnel : génie civil, électrotechnique, mécanique, économie-droit, gestion commerciale et spécialités industrielles.',
                [
                    $this->program('Professorat d\'Enseignement Technique Génie Civil', 'Bac+3', 'Éducation', 11, 'C,D,E,F', 'Formation pédagogique et technique pour enseigner le génie civil dans les lycées professionnels.'),
                    $this->program('Professorat Économie-Droit et Gestion', 'Bac+3', 'Éducation', 11, 'A1,A2,G1,G2', 'Préparation des enseignants des filières tertiaires de l\'enseignement technique.'),
                    $this->program('Professorat Électronique et Électrotechnique', 'Bac+3', 'Éducation', 11, 'C,D,E,F', 'Didactique et compétences techniques pour les filières industrielles.'),
                ]
            ),
            $this->school('Institut National Supérieur des Arts et de l\'Action Culturelle (INSAAC)', 'INSAAC', 'Abidjan', 'Lagunes', 'Grande école publique', 'https://insaac.edu.ci',
                'Institut public de Cocody dédié aux arts, au patrimoine et à l\'action culturelle. Il comprend notamment des écoles d\'arts plastiques, de cinéma, de musique et d\'action culturelle.',
                [
                    $this->program('Licence Arts Plastiques', 'Bac+3', 'Arts', 11, 'A1,A2', 'Pratique et théorie des arts visuels, design et création contemporaine.'),
                    $this->program('Licence Cinéma et Audiovisuel', 'Bac+3', 'Arts', 11, 'A1,A2', 'Réalisation, image, son et production audiovisuelle.'),
                    $this->program('Licence Action Culturelle', 'Bac+3', 'Arts', 10.5, 'A1,A2', 'Médiation, gestion de projets culturels et animation des territoires.'),
                ]
            ),
            $this->school('Institut National de Formation des Agents de Santé (INFAS)', 'INFAS', 'Abidjan', 'Lagunes', 'Grande école publique', 'https://www.infas.ci',
                'Institut public de formation paramédicale, implanté notamment à Treichville, avec des antennes régionales. Il forme infirmiers, sages-femmes et autres agents de santé par concours.',
                [
                    $this->program('Diplôme d\'Infirmier Diplômé d\'État', 'Bac+3', 'Santé', 12, 'C,D', 'Soins infirmiers, santé communautaire et pratique hospitalière.'),
                    $this->program('Diplôme de Sage-Femme', 'Bac+3', 'Santé', 12, 'C,D', 'Suivi de la grossesse, accouchement et santé maternelle et infantile.'),
                    $this->program('Diplôme de Technicien Supérieur de Santé', 'Bac+3', 'Santé', 11.5, 'C,D', 'Formations paramédicales spécialisées selon les filières ouvertes par l\'INFAS.'),
                ]
            ),
            $this->school('École Nationale d\'Administration (ENA)', 'ENA', 'Abidjan', 'Lagunes', 'Grande école publique', null,
                'Grande école publique de Cocody qui forme les cadres de l\'administration ivoirienne : attachés, administrateurs civils et cycles spécialisés, principalement par concours.',
                [
                    $this->program('Cycle Moyen Administration', 'Bac+3', 'Droit', 12, 'A1,A2,C,D,G1', 'Formation des cadres intermédiaires de la fonction publique.'),
                    $this->program('Cycle Supérieur Administration', 'Bac+5', 'Droit', 12.5, 'A1,A2,C,D', 'Préparation aux emplois d\'administrateur civil et de cadre supérieur de l\'État.'),
                ]
            ),
            $this->school('Académie Régionale des Sciences et Techniques de la Mer (ARSTM)', 'ARSTM', 'Abidjan', 'Lagunes', 'Grande école publique', 'https://www.arstm.net',
                'Académie régionale située à Yopougon, spécialisée dans la formation maritime, portuaire et para-maritime pour la Côte d\'Ivoire et la sous-région.',
                [
                    $this->program('Officier de la Marine Marchande', 'Bac+5', 'Logistique', 12, 'C,D,E', 'Navigation, conduite des navires et réglementation maritime internationale.'),
                    $this->program('Licence Logistique et Transport Maritime', 'Bac+3', 'Logistique', 11.5, 'C,D,G2', 'Exploitation portuaire, transit, shipping et chaîne logistique.'),
                    $this->program('BTS Maintenance des Équipements Portuaires', 'Bac+2', 'Logistique', 11, 'C,D,E,F', 'Maintenance des engins et installations des terminaux portuaires.'),
                ]
            ),
            $this->school('Institut National de la Jeunesse et des Sports (INJS)', 'INJS', 'Abidjan', 'Lagunes', 'Grande école publique', null,
                'Institut public de Marcory qui forme les professeurs d\'éducation physique et sportive, les cadres de jeunesse et les spécialistes de l\'animation sportive.',
                [
                    $this->program('Professorat d\'Éducation Physique et Sportive', 'Bac+3', 'Éducation', 11, 'A1,A2,C,D', 'Sciences du sport, pédagogie et encadrement des activités physiques en milieu scolaire.'),
                    $this->program('Conseiller de Jeunesse et d\'Animation', 'Bac+3', 'Éducation', 11, 'A1,A2', 'Animation socio-éducative, politiques de jeunesse et vie associative.'),
                ]
            ),
            $this->school('Université Internationale de Grand-Bassam (IUGB)', 'IUGB', 'Grand-Bassam', 'Sud-Comoé', 'Université privée', 'https://iugb.edu.ci',
                'Université privée d\'enseignement en anglais, située à Grand-Bassam. Elle propose des programmes en informatique, data science, ingénierie pétrolière, économie et relations internationales.',
                [
                    $this->program('Bachelor of Science in Computer Science', 'Bac+3', 'Informatique', 12, 'C,D,E', 'Cursus anglophone en informatique, algorithmique et génie logiciel.'),
                    $this->program('Bachelor of Science in Data Science', 'Bac+3', 'Statistique', 12, 'C,D,E', 'Statistique, programmation et analyse de données pour les métiers du numérique.'),
                    $this->program('Bachelor of Science in Petroleum Engineering', 'Bac+4', 'Mines', 12.5, 'C,D', 'Ingénierie pétrolière et énergétique, en lien avec le secteur extractif ouest-africain.'),
                ]
            ),
            $this->school('Université Catholique de l\'Afrique de l\'Ouest – Unité Universitaire d\'Abidjan (UCAO-UUA)', 'UCAO-UUA', 'Abidjan', 'Lagunes', 'Université privée', 'https://ucaouua.com',
                'Unité universitaire d\'Abidjan de l\'UCAO, située à Cocody. Elle propose des formations en droit, sciences politiques, gestion, communication et sciences sociales dans le réseau des universités catholiques d\'Afrique de l\'Ouest.',
                [
                    $this->program('Licence Droit', 'Bac+3', 'Droit', 11, 'A1,A2,C,D', 'Droit privé et public, avec une ouverture sur les métiers juridiques et institutionnels.'),
                    $this->program('Licence Science Politique', 'Bac+3', 'Droit', 11, 'A1,A2', 'Institutions, relations internationales et analyse des politiques publiques.'),
                    $this->program('Licence Gestion des Entreprises', 'Bac+3', 'Finance', 11, 'A1,A2,G1,G2', 'Management, marketing et gestion pour les organisations privées et associatives.'),
                ]
            ),
            $this->school('Institut Universitaire d\'Abidjan (IUA)', 'IUA', 'Abidjan', 'Lagunes', 'Université privée', 'https://www.iuaci.org',
                'Université privée située aux II Plateaux, proposant des licences et masters en gestion, finance, droit, informatique et communication, avec une orientation professionnalisante.',
                [
                    $this->program('Licence Gestion', 'Bac+3', 'Finance', 11, 'A1,A2,G1,G2', 'Management, comptabilité et gestion commerciale pour l\'insertion en entreprise.'),
                    $this->program('Master Finance-Banque', 'Bac+5', 'Finance', 12, 'C,D,G2', 'Analyse financière, banque et marchés pour les institutions financières ivoiriennes.'),
                    $this->program('Licence Informatique de Gestion', 'Bac+3', 'Informatique', 11.5, 'C,D,G2', 'Systèmes d\'information, bases de données et outils numériques de gestion.'),
                ]
            ),
            $this->school('Université de l\'Atlantique', 'UA', 'Abidjan', 'Lagunes', 'Université privée', 'https://www.uatlantique.org',
                'Université privée créée en 2000, avec des campus notamment à Abidjan, Bouaké, Grand-Bassam et San-Pédro. Elle forme en droit, économie-gestion, journalisme et communication.',
                [
                    $this->program('Licence Journalisme', 'Bac+3', 'Communication', 11, 'A1,A2', 'Techniques rédactionnelles, médias numériques et déontologie de l\'information.'),
                    $this->program('Licence Droit des Affaires', 'Bac+3', 'Droit', 11, 'A1,A2,G1', 'Droit commercial, des sociétés et contentieux pour les entreprises.'),
                    $this->program('Master Communication des Organisations', 'Bac+5', 'Communication', 12, 'A1,A2', 'Stratégie de communication, relations publiques et communication digitale.'),
                ]
            ),
            $this->school('Université Méthodiste de Côte d\'Ivoire (UMECI)', 'UMECI', 'Abidjan', 'Lagunes', 'Université privée', 'https://www.umeci.org.ci',
                'Université privée bilingue de Cocody, face au CHU, certifiée ISO 9001. Elle propose des UFR d\'économie-gestion, de droit et de langues-communication, ainsi que l\'ESMCT pour les BTS.',
                [
                    $this->program('Licence Finance-Banque-Assurance', 'Bac+3', 'Finance', 11, 'A1,C,D,G2', 'Techniques bancaires, assurance et gestion financière.'),
                    $this->program('Licence Droit Privé', 'Bac+3', 'Droit', 11, 'A1,A2', 'Droit civil, commercial et social pour les carrières juridiques.'),
                    $this->program('BTS Informatique de Gestion', 'Bac+2', 'Informatique', 10.5, 'C,D,G2', 'Développement d\'applications de gestion et maintenance des systèmes d\'information.'),
                ]
            ),
            $this->school('Université Nord-Sud / Institut Famah (UNS)', 'UNS', 'Abidjan', 'Lagunes', 'Université privée', 'https://www.uns-if.ci',
                'Université privée de Cocody, associée à l\'Institut Famah, proposant des formations professionnalisantes en gestion, informatique, communication et filières tertiaires.',
                [
                    $this->program('Licence Informatique de Gestion', 'Bac+3', 'Informatique', 11, 'C,D,G2', 'Informatique appliquée à la gestion, aux bases de données et aux systèmes d\'entreprise.'),
                    $this->program('BTS Assistant de Direction', 'Bac+2', 'Finance', 10, 'A1,A2,G1', 'Assistanat, bureautique, communication professionnelle et organisation.'),
                    $this->program('Licence Marketing et Commerce', 'Bac+3', 'Finance', 10.5, 'A1,A2,G1,G2', 'Techniques commerciales, marketing digital et relation client.'),
                ]
            ),
            $this->school('Université Internationale Privée d\'Abidjan (UIPA)', 'UIPA', 'Abidjan', 'Lagunes', 'Université privée', null,
                'Université privée implantée à la Riviera, proposant des cursus LMD en management, droit, informatique et communication pour les bacheliers et étudiants en poursuite d\'études.',
                [
                    $this->program('Licence Management', 'Bac+3', 'Finance', 11, 'A1,A2,G1,G2', 'Management des organisations, entrepreneuriat et gestion de projet.'),
                    $this->program('Licence Réseaux et Télécoms', 'Bac+3', 'Informatique', 11.5, 'C,D,E,F', 'Infrastructures réseaux, télécommunications et services numériques.'),
                ]
            ),
            $this->school('PIGIER Côte d\'Ivoire', 'PIGIER', 'Abidjan', 'Lagunes', 'Grande école privée', null,
                'Grande école privée du Plateau, spécialisée dans les formations tertiaires : comptabilité, gestion, commerce, ressources humaines et informatique de gestion, du BTS au bachelor.',
                [
                    $this->program('BTS Comptabilité et Gestion', 'Bac+2', 'Finance', 10.5, 'A1,A2,G1,G2', 'Comptabilité générale, fiscalité de base et gestion administrative.'),
                    $this->program('BTS Commerce International', 'Bac+2', 'Finance', 10.5, 'A1,A2,G1', 'Techniques du commerce, import-export et négociation.'),
                    $this->program('Bachelor Banque et Finance', 'Bac+3', 'Finance', 11, 'C,D,G2', 'Produits bancaires, analyse de crédit et relation clientèle professionnelle.'),
                ]
            ),
            $this->school('AGITEL-Formation', 'AGITEL', 'Abidjan', 'Lagunes', 'Grande école privée', 'https://agitel-formation.net',
                'Grande école privée de la Riviera, orientée vers les télécommunications, les réseaux, l\'informatique et les formations technologiques professionnalisantes.',
                [
                    $this->program('BTS Réseaux et Télécommunications', 'Bac+2', 'Informatique', 11, 'C,D,E,F', 'Installation et maintenance des réseaux d\'entreprise et des systèmes télécoms.'),
                    $this->program('Licence Professionnelle Génie Informatique', 'Bac+3', 'Informatique', 11.5, 'C,D,E,F', 'Développement, systèmes et support informatique pour les entreprises.'),
                ]
            ),
            $this->school('HETEC Abidjan', 'HETEC', 'Abidjan', 'Lagunes', 'Grande école privée', null,
                'École privée de Cocody proposant des formations en informatique, gestion, commerce et techniques tertiaires, du BTS au cycle bachelor.',
                [
                    $this->program('BTS Informatique Développeur', 'Bac+2', 'Informatique', 10.5, 'C,D,E', 'Programmation, web et bases de données pour un premier emploi technique.'),
                    $this->program('BTS Gestion Commerciale', 'Bac+2', 'Finance', 10, 'A1,A2,G1', 'Vente, marketing opérationnel et gestion de la relation client.'),
                ]
            ),
            $this->school('Groupe ITA (Institut de Technologie d\'Abidjan)', 'ITA', 'Abidjan', 'Lagunes', 'Grande école privée', null,
                'Groupe d\'écoles privées présent à Marcory et au Plateau, spécialisé dans les technologies, l\'informatique industrielle, la gestion et les formations professionnalisantes.',
                [
                    $this->program('BTS Informatique Industrielle', 'Bac+2', 'Informatique', 11, 'C,D,E,F', 'Automatismes, maintenance des systèmes et informatique appliquée à l\'industrie.'),
                    $this->program('Licence Génie Logiciel', 'Bac+3', 'Informatique', 11.5, 'C,D,E', 'Conception logicielle, développement web et mobile, gestion de projets numériques.'),
                ]
            ),
            $this->school('CERAP / Université Jésuite d\'Abidjan', 'CERAP', 'Abidjan', 'Lagunes', 'Université privée', 'https://cerap-inades.org',
                'Centre de recherche et d\'action pour la paix et Université Jésuite d\'Abidjan, à Cocody. L\'établissement propose des formations en sciences sociales, action pour la paix, management et leadership.',
                [
                    $this->program('Licence Sciences Sociales et Développement', 'Bac+3', 'Droit', 11, 'A1,A2', 'Analyse sociale, développement local et action citoyenne.'),
                    $this->program('Master Action pour la Paix et Leadership', 'Bac+5', 'Droit', 12, 'A1,A2,C,D', 'Médiation, gouvernance, éthique et conduite de projets de paix.'),
                ]
            ),
            $this->school('ESMA (École Supérieure des Métiers de l\'Audiovisuel)', 'ESMA', 'Abidjan', 'Lagunes', 'Grande école privée', 'https://www.esma-edu.net',
                'École privée de la Riviera dédiée aux métiers de l\'audiovisuel, du multimédia et de la communication : réalisation, montage, infographie, journalisme et production de contenus.',
                [
                    $this->program('BTS Audiovisuel et Montage', 'Bac+2', 'Arts', 10.5, 'A1,A2', 'Prise de vue, son, montage et post-production.'),
                    $this->program('Licence Communication et Multimédia', 'Bac+3', 'Communication', 11, 'A1,A2', 'Création de contenus, communication digitale et production multimédia.'),
                ]
            ),
            $this->school('Institut Ivoirien de Technologie (IIT Grand-Bassam)', 'IIT', 'Grand-Bassam', 'Sud-Comoé', 'Grande école privée', null,
                'Grande école privée d\'ingénieurs à Grand-Bassam, orientée vers les sciences de l\'ingénieur, les technologies et les formations scientifiques professionnalisantes.',
                [
                    $this->program('Cycle Ingénieur Génie Informatique', 'Bac+5', 'Informatique', 12.5, 'C,D,E', 'Formation d\'ingénieur en informatique, systèmes et réseaux.'),
                    $this->program('Cycle Ingénieur Génie Civil', 'Bac+5', 'BTP', 12, 'C,D,E', 'Ingénierie de la construction et conduite de projets d\'infrastructures.'),
                ]
            ),
            $this->school('Lycée Technique d\'Abidjan', 'LTA', 'Abidjan', 'Lagunes', 'Lycée Technique', null,
                'Établissement technique d\'Abidjan proposant des BTS après le baccalauréat, notamment en informatique et en comptabilité, pour une insertion professionnelle rapide.',
                [
                    $this->program('BTS Informatique', 'Bac+2', 'Informatique', 10, 'C,D,E,F', 'Développement, maintenance et support des systèmes informatiques.'),
                    $this->program('BTS Comptabilité', 'Bac+2', 'Finance', 10, 'A1,A2,C,D,G2', 'Tenue des comptes, fiscalité de base et gestion administrative.'),
                ]
            ),
        ];
    }

    private function trainings(): array
    {
        return [
            $this->training('BTS Informatique', 'BTS', 'Informatique', 'Bac+2', 'C,D,E,F', 'LTA', 'Formation courte en développement, maintenance et support, proposée notamment au Lycée Technique d\'Abidjan.'),
            $this->training('Licence en Gestion', 'Licence', 'Finance', 'Bac+3', 'A1,A2,G1,G2', 'IUA', 'Parcours de gestion d\'entreprise combinant management, comptabilité et marketing.'),
            $this->training('Master en Data Science', 'Master', 'Statistique', 'Bac+5', 'C,D,E', 'UVCI', 'Spécialisation en science des données, statistique et intelligence artificielle.'),
            $this->training('Formation Entrepreneuriat', 'Professionnelle', 'Finance', 'Variable', 'A1,A2,C,D,E,F,G1,G2', null, 'Parcours court pour structurer un projet, comprendre le marché ivoirien et formaliser une activité.'),
            $this->training('Licence Informatique UFHB', 'Licence', 'Informatique', 'Bac+3', 'C,D,E', 'UFHB', 'Licence publique d\'informatique à Cocody, base des métiers du développement et des systèmes d\'information.'),
            $this->training('Licence IA et Robotique UVCI', 'Licence', 'Informatique', 'Bac+3', 'C,D,E', 'UVCI', 'Formation à distance en intelligence artificielle, données et robotique.'),
            $this->training('Cycle Ingénieur ESATIC', 'Cycle Ingénieur', 'Informatique', 'Bac+5', 'A1,C,D,E,F', 'ESATIC', 'Cursus ingénieur des TIC accessible principalement par concours.'),
            $this->training('Cycle Ingénieur ESI INP-HB', 'Cycle Ingénieur', 'Informatique', 'Bac+5', 'C,D,E', 'INP-HB', 'Formation d\'ingénieur informaticien à l\'École Supérieure d\'Industrie de Yamoussoukro.'),
            $this->training('Bachelor Computer Science IUGB', 'Licence', 'Informatique', 'Bac+3', 'C,D,E', 'IUGB', 'Cursus anglophone en informatique à Grand-Bassam.'),
            $this->training('Licence Cybersécurité UVCI', 'Licence', 'Informatique', 'Bac+3', 'C,D,E,F', 'UVCI', 'Réseaux, sécurité des systèmes et protection des données.'),
            $this->training('Cycle Ingénieur Génie Civil INP-HB', 'Cycle Ingénieur', 'BTP', 'Bac+5', 'C,D,E', 'INP-HB', 'Ingénierie des infrastructures à l\'ESTP de Yamoussoukro.'),
            $this->training('Licence Génie Civil USP', 'Licence', 'BTP', 'Bac+3', 'C,D,E,F', 'USP', 'Construction et BTP au service du développement du littoral et du port de San-Pédro.'),
            $this->training('Licence Architecture Bondoukou', 'Licence', 'BTP', 'Bac+3', 'A1,C,D,E', 'UBO', 'Formation en architecture à l\'ENSAU de l\'Université de Bondoukou.'),
            $this->training('Cycle Ingénieur Agronomie INP-HB', 'Cycle Ingénieur', 'Agronomie', 'Bac+5', 'C,D', 'INP-HB', 'Agronomie tropicale et agro-industrie à l\'École Supérieure d\'Agronomie.'),
            $this->training('Licence Agroforesterie UJLoG', 'Licence', 'Agronomie', 'Bac+3', 'C,D', 'UJLoG', 'Systèmes agroforestiers et productions du Centre-Ouest ivoirien.'),
            $this->training('Licence Sciences Biologiques UPGC', 'Licence', 'Agronomie', 'Bac+3', 'C,D', 'UPGC', 'Biologie appliquée à l\'agriculture et à l\'agro-industrie dans le nord.'),
            $this->training('Licence Sciences de la Nature UNA', 'Licence', 'Agronomie', 'Bac+3', 'C,D', 'UNA', 'Sciences de la nature, environnement et agroalimentaire à Abobo-Adjamé.'),
            $this->training('Licence Mines et Géologie UMan', 'Licence', 'Mines', 'Bac+3', 'C,D', 'UMan', 'Géosciences et mines dans le District des Montagnes.'),
            $this->training('Cycle Ingénieur Mines INP-HB', 'Cycle Ingénieur', 'Mines', 'Bac+5', 'C,D,E', 'INP-HB', 'Formation d\'ingénieur à l\'École Supérieure des Mines et de Géologie.'),
            $this->training('Ingénieur Statisticien Économiste ENSEA', 'Cycle Ingénieur', 'Statistique', 'Bac+5', 'C,D,E', 'ENSEA', 'Statistique, économie appliquée et data science, recrutement par concours.'),
            $this->training('Analyste Statisticien ENSEA', 'Licence', 'Statistique', 'Bac+3', 'C,D,E', 'ENSEA', 'Cycle d\'analyste pour la production et l\'analyse de données.'),
            $this->training('Bachelor Data Science IUGB', 'Licence', 'Statistique', 'Bac+3', 'C,D,E', 'IUGB', 'Data science en anglais à Grand-Bassam.'),
            $this->training('Doctorat de Médecine UFHB', 'Doctorat', 'Santé', 'Bac+7', 'C,D', 'UFHB', 'Cursus médical de référence à l\'UFR Sciences Médicales d\'Abidjan.'),
            $this->training('Doctorat de Pharmacie UFHB', 'Doctorat', 'Santé', 'Bac+6', 'C,D', 'UFHB', 'Formation des pharmaciens à l\'UFR Sciences Pharmaceutiques et Biologiques.'),
            $this->training('Doctorat d\'Odontostomatologie UFHB', 'Doctorat', 'Santé', 'Bac+6', 'C,D', 'UFHB', 'Cursus de chirurgie dentaire à Abidjan.'),
            $this->training('Doctorat de Médecine UAO', 'Doctorat', 'Santé', 'Bac+7', 'C,D', 'UAO', 'Formation médicale à Bouaké pour renforcer l\'offre de soins dans le centre du pays.'),
            $this->training('Diplôme d\'Infirmier INFAS', 'Professionnelle', 'Santé', 'Bac+3', 'C,D', 'INFAS', 'Formation paramédicale en soins infirmiers, accessible par concours.'),
            $this->training('Diplôme de Sage-Femme INFAS', 'Professionnelle', 'Santé', 'Bac+3', 'C,D', 'INFAS', 'Santé maternelle, suivi de grossesse et accouchement.'),
            $this->training('Licence Droit UFHB', 'Licence', 'Droit', 'Bac+3', 'A1,A2,C,D', 'UFHB', 'Droit privé, public et sciences criminelles à Cocody.'),
            $this->training('Licence Droit UAO', 'Licence', 'Droit', 'Bac+3', 'A1,A2,C,D', 'UAO', 'Formation juridique à Bouaké.'),
            $this->training('Licence Science Politique UCAO-UUA', 'Licence', 'Droit', 'Bac+3', 'A1,A2', 'UCAO-UUA', 'Institutions, politiques publiques et relations internationales.'),
            $this->training('Cycle Supérieur ENA', 'Master', 'Droit', 'Bac+5', 'A1,A2,C,D', 'ENA', 'Préparation aux emplois de cadre supérieur de l\'administration ivoirienne.'),
            $this->training('Cycle Ingénieur ESCAE INP-HB', 'Cycle Ingénieur', 'Finance', 'Bac+5', 'C,D,G2', 'INP-HB', 'Management, finance et contrôle de gestion à l\'ESCAE.'),
            $this->training('BTS Comptabilité PIGIER', 'BTS', 'Finance', 'Bac+2', 'A1,A2,G1,G2', 'PIGIER', 'Comptabilité et gestion pour une insertion rapide en entreprise.'),
            $this->training('Master Finance-Banque IUA', 'Master', 'Finance', 'Bac+5', 'C,D,G2', 'IUA', 'Banque, finance et analyse des organisations.'),
            $this->training('Licence Finance-Banque UMECI', 'Licence', 'Finance', 'Bac+3', 'A1,C,D,G2', 'UMECI', 'Finance, banque et assurance à Cocody.'),
            $this->training('Licence Logistique Portuaire USP', 'Licence', 'Logistique', 'Bac+3', 'C,D,G2', 'USP', 'Transport, transit et exploitation portuaire à San-Pédro.'),
            $this->training('Officier Marine Marchande ARSTM', 'Cycle Ingénieur', 'Logistique', 'Bac+5', 'C,D,E', 'ARSTM', 'Formation des officiers de pont et de machine pour la marine marchande.'),
            $this->training('Professorat de Lycée ENS', 'Master', 'Éducation', 'Bac+5', 'A1,A2,C,D', 'ENS', 'Formation des professeurs de lycée par concours à l\'ENS d\'Abidjan.'),
            $this->training('Professorat Enseignement Technique IPNETP', 'Licence', 'Éducation', 'Bac+3', 'C,D,E,F,G1,G2', 'IPNETP', 'Formation des enseignants de l\'enseignement technique et professionnel.'),
            $this->training('Licence Cinéma et Audiovisuel INSAAC', 'Licence', 'Arts', 'Bac+3', 'A1,A2', 'INSAAC', 'Réalisation, image et production audiovisuelle à Cocody.'),
            $this->training('Licence Communication Multimédia ESMA', 'Licence', 'Communication', 'Bac+3', 'A1,A2', 'ESMA', 'Métiers de l\'audiovisuel, du multimédia et de la communication digitale.'),
            $this->training('Licence Journalisme Université de l\'Atlantique', 'Licence', 'Communication', 'Bac+3', 'A1,A2', 'UA', 'Journalisme et médias pour la presse, la radio, la télévision et le web.'),
            $this->training('BTS Réseaux AGITEL', 'BTS', 'Informatique', 'Bac+2', 'C,D,E,F', 'AGITEL', 'Réseaux et télécommunications pour les opérateurs et entreprises.'),
            $this->training('Cycle Ingénieur IIT Grand-Bassam', 'Cycle Ingénieur', 'Informatique', 'Bac+5', 'C,D,E', 'IIT', 'Génie informatique et sciences de l\'ingénieur à Grand-Bassam.'),
        ];
    }

    private function careers(): array
    {
        return [
            $this->career('Ingénieur Informatique', 'Informatique', 'Bac+5', 'C,D,E', 'Programmation, architecture logicielle, bases de données, gestion de projet', 'Très demandé dans les banques, télécoms, administrations et startups d\'Abidjan. Les profils capables de livrer des applications fiables restent recherchés.', 'Conçoit, développe et maintient des systèmes d\'information pour les entreprises, l\'État et les fintechs en Côte d\'Ivoire.'),
            $this->career('Développeur Web et Mobile', 'Informatique', 'Bac+2 / Bac+3', 'C,D,E,F', 'HTML, JavaScript, frameworks, API, UX, anglais technique', 'Le marché ivoirien du digital recrute des développeurs opérationnels, y compris après un BTS ou une licence professionnalisante.', 'Crée des sites, applications mobiles et services en ligne pour les entreprises, médias et administrations.'),
            $this->career('Data Scientist', 'Informatique', 'Bac+5', 'C,D,E', 'Statistique, Python, SQL, visualisation, esprit critique', 'Les banques, opérateurs télécoms et institutions publiques structurent progressivement des équipes data.', 'Collecte, analyse et modélise des données pour aider à la décision dans les organisations publiques et privées.'),
            $this->career('Analyste Cybersécurité', 'Informatique', 'Bac+3 / Bac+5', 'C,D,E,F', 'Réseaux, systèmes, audit, veille, rigueur', 'La digitalisation des banques, administrations et opérateurs accroît le besoin de spécialistes de la sécurité.', 'Protège les systèmes d\'information, détecte les incidents et sensibilise les utilisateurs aux risques numériques.'),
            $this->career('Administrateur Réseaux', 'Informatique', 'Bac+2 / Bac+3', 'C,D,E,F', 'TCP/IP, Windows/Linux, supervision, maintenance', 'Les entreprises et FAI ont besoin de techniciens capables de maintenir des infrastructures stables.', 'Installe, configure et supervise les réseaux informatiques et télécoms d\'une organisation.'),
            $this->career('Chef de Projet Digital', 'Informatique', 'Bac+5', 'A1,C,D,G2', 'Cadrage, communication, méthodes agiles, suivi budgétaire', 'Les projets de transformation numérique se multiplient dans les services, le commerce et le secteur public.', 'Pilote des projets numériques entre métiers, prestataires et utilisateurs.'),
            $this->career('Ingénieur Génie Civil', 'BTP', 'Bac+5', 'C,D,E', 'Calcul de structures, lecture de plans, conduite de chantier, normes', 'Les programmes d\'infrastructures, de logements et d\'équipements publics soutiennent la demande d\'ingénieurs BTP.', 'Conçoit et supervise des ouvrages : bâtiments, routes, ponts et réseaux divers.'),
            $this->career('Architecte', 'BTP', 'Bac+5', 'A1,C,D,E', 'Dessin, conception spatiale, réglementation, créativité', 'L\'urbanisation d\'Abidjan et des villes de l\'intérieur crée des besoins en conception architecturale et en réhabilitation.', 'Conçoit des bâtiments et des espaces en tenant compte des usages, du climat et des règles d\'urbanisme.'),
            $this->career('Conducteur de Travaux', 'BTP', 'Bac+2 / Bac+3', 'C,D,E,F', 'Organisation de chantier, sécurité, métré, management d\'équipe', 'Les entreprises de BTP recrutent des profils capables de tenir délais, coûts et qualité sur le terrain.', 'Organise et suit l\'exécution d\'un chantier, de la préparation à la réception des ouvrages.'),
            $this->career('Ingénieur des Mines', 'Mines', 'Bac+5', 'C,D,E', 'Géologie, exploitation, sécurité minière, environnement', 'Le secteur minier ivoirien offre des postes en exploration, production et conformité environnementale.', 'Planifie et supervise l\'exploration ou l\'exploitation de gisements, dans le respect des normes de sécurité.'),
            $this->career('Géologue', 'Mines', 'Bac+3 / Bac+5', 'C,D', 'Cartographie, pétrographie, SIG, travail de terrain', 'Les projets miniers, d\'eau et d\'infrastructures ont besoin de géologues de terrain et de bureau.', 'Étudie les sols, sous-sols et ressources pour les mines, le BTP, l\'eau et l\'environnement.'),
            $this->career('Urbaniste', 'BTP', 'Bac+5', 'A1,A2,C,D', 'Aménagement, cartographie, concertation, réglementation', 'La croissance urbaine d\'Abidjan, Bouaké, San-Pédro et des villes secondaires renforce le besoin d\'aménageurs.', 'Planifie le développement des villes, des quartiers et des équipements collectifs.'),
            $this->career('Ingénieur Agronome', 'Agronomie', 'Bac+5', 'C,D', 'Agronomie tropicale, expérimentation, conseil, gestion de projet', 'L\'agriculture reste un pilier de l\'économie ivoirienne : cacao, anacarde, hévéa, vivriers et agro-industrie.', 'Améliore les systèmes de production agricole et accompagne les filières et coopératives.'),
            $this->career('Technicien Agro-industrie', 'Agronomie', 'Bac+2 / Bac+3', 'C,D', 'Procédés, qualité, hygiène, maintenance de premier niveau', 'Les unités de transformation de cacao, anacarde et produits alimentaires recrutent des techniciens de production.', 'Supervise la transformation, le contrôle qualité et le conditionnement des produits agricoles.'),
            $this->career('Chargé d\'Études Environnement', 'Agronomie', 'Bac+3 / Bac+5', 'C,D', 'Études d\'impact, réglementation, terrain, rédaction', 'Les projets miniers, industriels et d\'infrastructures doivent intégrer des études environnementales.', 'Réalise des diagnostics et suivis environnementaux pour les entreprises et les collectivités.'),
            $this->career('Médecin', 'Santé', 'Bac+7', 'C,D', 'Sciences médicales, diagnostic, relation patient, éthique', 'Le système de santé ivoirien a besoin de médecins généralistes et spécialistes, en ville comme à l\'intérieur du pays.', 'Diagnostique, soigne et oriente les patients dans les hôpitaux, cliniques et centres de santé.'),
            $this->career('Pharmacien', 'Santé', 'Bac+6', 'C,D', 'Pharmacologie, conseil, réglementation, gestion d\'officine', 'Les officines, hôpitaux et industries pharmaceutiques offrent des débouchés stables.', 'Dispense les médicaments, conseille les patients et peut exercer en industrie ou en biologie.'),
            $this->career('Chirurgien-Dentiste', 'Santé', 'Bac+6', 'C,D', 'Odontologie, dextérité, prévention, relation patient', 'L\'offre de soins bucco-dentaires reste insuffisante hors des grands centres urbains.', 'Prévient et soigne les affections de la bouche et des dents.'),
            $this->career('Infirmier Diplômé d\'État', 'Santé', 'Bac+3', 'C,D', 'Soins, hygiène, urgence, travail en équipe', 'Les hôpitaux, cliniques et programmes de santé communautaire recrutent régulièrement des infirmiers.', 'Assure les soins, le suivi des patients et l\'éducation à la santé.'),
            $this->career('Sage-Femme', 'Santé', 'Bac+3', 'C,D', 'Obstétrique, écoute, urgence, santé communautaire', 'La santé maternelle et infantile demeure une priorité nationale.', 'Accompagne la grossesse, l\'accouchement et le suivi postnatal.'),
            $this->career('Comptable', 'Finance', 'Bac+2 / Bac+3', 'G2,A1,C,D', 'Comptabilité SYSCOHADA, fiscalité, Excel, rigueur', 'Toutes les entreprises, ONG et administrations ont besoin de comptables fiables.', 'Tient les comptes, prépare les états financiers et suit les obligations fiscales.'),
            $this->career('Auditeur', 'Finance', 'Bac+5', 'C,D,G2', 'Normes, analyse, indépendance, rédaction', 'Les cabinets et directions financières recherchent des profils capables de contrôler les comptes et les processus.', 'Vérifie la régularité des comptes et formule des recommandations de contrôle interne.'),
            $this->career('Contrôleur de Gestion', 'Finance', 'Bac+5', 'C,D,G2', 'Budgets, tableaux de bord, analyse des écarts, communication', 'Les entreprises structurées d\'Abidjan renforcent leurs fonctions de pilotage de la performance.', 'Suit les budgets, analyse les coûts et aide la direction à décider.'),
            $this->career('Conseiller Bancaire', 'Finance', 'Bac+3', 'A1,G2,C,D', 'Relation client, produits bancaires, analyse de dossier', 'Le réseau bancaire et de microfinance ivoirien recrute des chargés de clientèle.', 'Accompagne les particuliers et entreprises dans leurs opérations et financements.'),
            $this->career('Analyste Financier', 'Finance', 'Bac+5', 'C,D,G2', 'Analyse financière, modélisation, marchés, anglais', 'Les banques, assurances et directions financières valorisent les profils quantitatifs.', 'Évalue la santé financière d\'une entreprise, d\'un projet ou d\'un portefeuille.'),
            $this->career('Entrepreneur', 'Finance', 'Variable', 'A1,A2,C,D,E,F,G1,G2', 'Initiative, gestion, vente, résilience', 'L\'écosystème ivoirien encourage la création d\'entreprise, notamment dans l\'agro, le digital et les services.', 'Crée et développe une activité économique, de l\'idée jusqu\'à la commercialisation.'),
            $this->career('Juriste d\'Entreprise', 'Droit', 'Bac+3 / Bac+5', 'A1,A2,C,D', 'Droit des affaires, rédaction, veille, négociation', 'Les entreprises et cabinets d\'Abidjan ont besoin de juristes pour les contrats et la conformité.', 'Conseille l\'organisation sur les contrats, le droit social et la réglementation.'),
            $this->career('Magistrat', 'Droit', 'Bac+5', 'A1,A2', 'Droit, impartialité, rédaction, éthique', 'La magistrature se prépare après des études de droit et des concours ou formations spécialisées.', 'Rend la justice en tant que juge ou représente la société en tant que parquetier.'),
            $this->career('Administrateur Civil', 'Droit', 'Bac+5', 'A1,A2,C,D', 'Droit public, rédaction administrative, management public', 'La fonction publique recrute des cadres pour concevoir et mettre en œuvre les politiques de l\'État.', 'Conçoit, coordonne et évalue l\'action administrative dans les ministères et institutions.'),
            $this->career('Diplomate', 'Droit', 'Bac+5', 'A1,A2', 'Relations internationales, langues, culture générale, négociation', 'Le ministère des Affaires étrangères et les organisations internationales offrent des parcours sélectifs.', 'Représente la Côte d\'Ivoire et suit les dossiers internationaux.'),
            $this->career('Journaliste', 'Communication', 'Bac+3', 'A1,A2', 'Écriture, investigation, éthique, outils numériques', 'La presse, la radio, la télévision et les médias en ligne recrutent des journalistes polyvalents.', 'Collecte, vérifie et diffuse l\'information pour le public.'),
            $this->career('Chargé de Communication', 'Communication', 'Bac+3 / Bac+5', 'A1,A2', 'Rédaction, réseaux sociaux, événementiel, stratégie', 'Les entreprises, institutions et ONG professionnalisent leur communication.', 'Conçoit et met en œuvre la communication interne et externe d\'une organisation.'),
            $this->career('Réalisateur Audiovisuel', 'Arts', 'Bac+2 / Bac+3', 'A1,A2', 'Image, son, montage, narration, travail d\'équipe', 'La production de contenus pour la télévision, le web et la publicité se développe à Abidjan.', 'Conçoit et réalise des films, reportages, clips ou contenus institutionnels.'),
            $this->career('Enseignant', 'Éducation', 'Bac+3', 'A1,A2,C,D', 'Maîtrise disciplinaire, pédagogie, patience, communication', 'L\'éducation nationale et le privé recrutent des enseignants du primaire, du collège et du lycée.', 'Transmet des savoirs et accompagne les élèves dans leur progression scolaire.'),
            $this->career('Conseiller d\'Orientation', 'Éducation', 'Bac+3', 'A1,A2,C,D', 'Écoute, connaissance des filières, animation, éthique', 'Les établissements scolaires ont besoin de professionnels capables d\'aider les élèves à construire leur projet.', 'Informe et accompagne les élèves et les familles dans les choix d\'études et de métiers.'),
            $this->career('Inspecteur d\'Éducation', 'Éducation', 'Bac+5', 'A1,A2,C,D', 'Encadrement, évaluation, réglementation scolaire', 'Les corps d\'encadrement de l\'éducation nationale se préparent notamment via l\'ENS.', 'Contrôle et accompagne les établissements et les personnels éducatifs.'),
            $this->career('Logisticien Portuaire', 'Logistique', 'Bac+3', 'C,D,G2', 'Organisation des flux, douane, anglais, outils de suivi', 'Les ports d\'Abidjan et de San-Pédro sont des hubs majeurs pour l\'emploi logistique.', 'Organise le passage des marchandises entre navires, terminaux, entrepôts et clients.'),
            $this->career('Officier de Marine Marchande', 'Logistique', 'Bac+5', 'C,D,E', 'Navigation, sécurité, anglais maritime, discipline', 'Le transport maritime régional offre des carrières embarquées et à terre.', 'Conduit ou exploite un navire de commerce dans le respect des règles internationales.'),
            $this->career('Transitaire', 'Logistique', 'Bac+2 / Bac+3', 'A1,G1,G2,C,D', 'Procédures douanières, documents, relation client, rigueur', 'Le commerce extérieur ivoirien s\'appuie sur des transitaires pour le dédouanement et l\'acheminement.', 'Organise les formalités et le transport des marchandises à l\'import et à l\'export.'),
            $this->career('Statisticien', 'Statistique', 'Bac+3 / Bac+5', 'C,D,E', 'Statistique, enquêtes, logiciels, rédaction', 'L\'INS, les ministères, les banques et les projets de développement recrutent des statisticiens.', 'Produit et analyse des indicateurs pour éclairer les décisions publiques et privées.'),
        ];
    }

    private function opportunities(): array
    {
        return [
            $this->opportunity('Orientation post-BAC MESRS', 'orientation', 'link', 'https://bac.mesrs-ci.net', 'Portail officiel d\'orientation des bacheliers du MESRS. Les candidats s\'inscrivent, formulent leurs choix d\'établissement et de filière, puis suivent leur affectation. L\'ancien accès orienter.mesrs-ci.net a été remplacé par ce portail.'),
            $this->opportunity('Bourses nationales MESRS / DOB', 'orientation', 'link', 'https://inscription.mesrs-ci.net/dob', 'Campagnes de la Direction de l\'Orientation et des Bourses pour l\'attribution et le renouvellement des bourses d\'études en Côte d\'Ivoire, dans les universités et grandes écoles publiques et privées.'),
            $this->opportunity('Concours d\'entrée INP-HB', 'formation', 'link', 'https://inphb.edu.ci', 'L\'Institut National Polytechnique Félix Houphouët-Boigny recrute principalement par concours pour ses écoles d\'ingénieurs, d\'agronomie, de mines, de commerce et sa classe préparatoire à Yamoussoukro.'),
            $this->opportunity('Concours d\'entrée ESATIC', 'formation', 'link', 'https://esatic.ci', 'L\'ESATIC organise des concours d\'entrée pour les bacheliers et les titulaires de Bac+2/+3 souhaitant suivre des formations en informatique, réseaux, télécoms et cybersécurité à Treichville.'),
            $this->opportunity('Concours ENSEA Abidjan', 'formation', 'link', 'https://www.ensea.ed.ci', 'L\'ENSEA recrute par concours les futurs analystes statisticiens et ingénieurs statisticiens économistes. Les résultats et calendriers sont publiés sur le site de l\'école.'),
            $this->opportunity('Concours ENS d\'Abidjan', 'formation', 'link', 'https://ensabidjan.ci', 'L\'École Normale Supérieure ouvre des concours pour le professorat de collège et de lycée, ainsi que pour certains emplois d\'encadrement de l\'éducation nationale.'),
            $this->opportunity('Concours INFAS', 'formation', 'link', 'https://www.infas.ci', 'L\'Institut National de Formation des Agents de Santé recrute par concours pour les formations d\'infirmier, de sage-femme et d\'autres filières paramédicales.'),
            $this->opportunity('Concours ENA Côte d\'Ivoire', 'formation', 'article', null, 'L\'École Nationale d\'Administration organise des concours d\'entrée aux cycles de formation des cadres de l\'administration ivoirienne. Les avis officiels sont publiés par l\'ENA et le ministère de la Fonction publique.'),
            $this->opportunity('Concours ARSTM', 'formation', 'link', 'https://www.arstm.net', 'L\'Académie Régionale des Sciences et Techniques de la Mer recrute pour les formations maritimes, portuaires et de logistique à Yopougon.'),
            $this->opportunity('Orange Digital Center Abidjan', 'competence', 'link', 'https://www.orange.ci', 'Programmes gratuits ou accompagnés de formation au numérique, au code, à l\'entrepreneuriat et à l\'employabilité portés par Orange en Côte d\'Ivoire. Consulter les appels à candidatures en cours.'),
            $this->opportunity('MTN Skills Academy', 'competence', 'article', null, 'Parcours de renforcement des compétences numériques et professionnelles proposés autour de l\'écosystème MTN en Côte d\'Ivoire, utiles pour les élèves et étudiants intéressés par le digital.'),
            $this->opportunity('Salon de l\'Orientation et des Métiers d\'Abidjan', 'orientation', 'article', null, 'Rendez-vous d\'information réunissant universités, grandes écoles, centres de formation et professionnels pour aider les élèves de terminale à comparer les filières et les débouchés.'),
            $this->opportunity('Journées Portes Ouvertes UFHB', 'formation', 'link', 'https://univ-fhb.edu.ci', 'L\'Université Félix Houphouët-Boigny organise des temps d\'information pour présenter ses UFR, conditions d\'accès et vie de campus à Cocody et Bingerville.'),
            $this->opportunity('Journées Portes Ouvertes UNA', 'formation', 'link', 'https://site.una.edu.ci', 'L\'Université Nangui Abrogoua accueille les futurs étudiants pour présenter ses formations en sciences, environnement, agroalimentaire et numérique à Abobo-Adjamé.'),
            $this->opportunity('Journées Portes Ouvertes INP-HB', 'formation', 'link', 'https://inphb.edu.ci', 'L\'INP-HB présente ses écoles, concours, classes préparatoires et débouchés lors de rencontres d\'information à Yamoussoukro.'),
            $this->opportunity('Bourses d\'excellence UEMOA', 'orientation', 'article', null, 'Programmes de bourses et d\'appui à la mobilité étudiante dans l\'espace UEMOA, destinés notamment aux étudiants méritants poursuivant des études supérieures dans la sous-région.'),
            $this->opportunity('Bourses et programmes BAD', 'orientation', 'link', 'https://www.afdb.org', 'La Banque africaine de développement propose des stages, programmes jeunes et opportunités de formation utiles aux étudiants ivoiriens intéressés par le développement, l\'économie et les politiques publiques.'),
            $this->opportunity('Campus France Côte d\'Ivoire', 'orientation', 'link', 'https://www.ivoire.campusfrance.org', 'Espace Campus France d\'Abidjan : information sur les études en France, la procédure Études en France et les démarches de candidature pour les étudiants ivoiriens.'),
            $this->opportunity('Programmes de mentorat STEM', 'competence', 'article', null, 'Initiatives de mentorat en sciences, technologie, ingénierie et mathématiques pour aider les lycéens, en particulier les filles, à se projeter vers les filières scientifiques et techniques.'),
            $this->opportunity('Ateliers de préparation au BAC', 'competence', 'article', null, 'Séances de révision, méthodologie et entraînement aux épreuves du baccalauréat ivoirien, organisées par des établissements, associations ou plateformes d\'accompagnement scolaire.'),
            $this->opportunity('Ateliers de préparation aux concours des grandes écoles', 'formation', 'article', null, 'Préparation ciblée aux concours INP-HB, ESATIC, ENSEA, ENS et autres grandes écoles : mathématiques, culture générale, tests et entretiens.'),
            $this->opportunity('Inscription et spécialités UVCI', 'formation', 'link', 'https://uvci.online', 'L\'Université Virtuelle de Côte d\'Ivoire présente ses licences et masters à distance en informatique, intelligence artificielle, communication digitale et management de l\'innovation.'),
            $this->opportunity('Bourses d\'études hors Côte d\'Ivoire', 'orientation', 'link', 'https://inscription.mesrs-ci.net/dob/bhci', 'Campagne MESRS pour les étudiants ivoiriens régulièrement inscrits à l\'étranger, notamment en cycle ingénieur, master et doctorat dans des spécialités utiles au pays.'),
            $this->opportunity('Ministère de l\'Enseignement Supérieur et de la Recherche Scientifique', 'orientation', 'link', 'https://www.enseignement.gouv.ci', 'Site institutionnel du MESRS : actualités, communiqués, établissements reconnus et informations officielles sur l\'enseignement supérieur ivoirien.'),
        ];
    }

    private function school(
        string $name,
        string $acronym,
        string $city,
        string $region,
        string $type,
        ?string $website,
        string $description,
        array $programs
    ): array {
        return compact('name', 'acronym', 'city', 'region', 'type', 'website', 'description', 'programs');
    }

    private function program(
        string $name,
        string $level,
        string $domain,
        float $minAverage,
        string $series,
        string $description
    ): array {
        return [
            'name' => $name,
            'level' => $level,
            'domain' => $domain,
            'min_average' => $minAverage,
            'series_required' => $series,
            'description' => $description,
        ];
    }

    private function training(
        string $name,
        string $type,
        string $domain,
        string $level,
        string $series,
        ?string $acronym,
        string $description
    ): array {
        return [
            'name' => $name,
            'type' => $type,
            'domain' => $domain,
            'level' => $level,
            'series_required' => $series,
            'acronym' => $acronym,
            'description' => $description,
        ];
    }

    private function career(
        string $name,
        string $domain,
        string $level,
        string $series,
        string $skills,
        string $outlook,
        string $description
    ): array {
        return [
            'name' => $name,
            'domain' => $domain,
            'level_required' => $level,
            'series_recommended' => $series,
            'skills' => $skills,
            'outlook' => $outlook,
            'description' => $description,
        ];
    }

    private function opportunity(string $title, string $category, string $type, ?string $url, string $description): array
    {
        return compact('title', 'category', 'type', 'url', 'description');
    }
}
