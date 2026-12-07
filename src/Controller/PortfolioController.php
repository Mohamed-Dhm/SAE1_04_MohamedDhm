<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PortfolioController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('portfolio/index.html.twig');
    }

    #[Route('/cv', name: 'app_cv')]
    public function cv(): Response
    {
        return $this->render('portfolio/cv.html.twig');
    }

    #[Route('/competences', name: 'app_competences')]
    public function competences(): Response
    {
        $competences = [
            [
                'code' => 'AC11.01',
                'bloc' => 'RT1',
                'titre' => 'Maîtriser les lois fondamentales de l’électricité afin d’intervenir sur des équipements de réseaux et télécommunications',
                'ressource' => 'SAÉ 1.03',
                'niveau' => 3,
                'contexte' => 'Dans le cadre de la SAÉ 1.03, il fallait déterminer le type de câble, la distance maximale, le débit supporté et le niveau de blindage adapté pour éviter les interférences électromagnétiques des machines et du réseau électrique.',
                'description' => 'Choix argumenté de la catégorie de câble (blindage STP/FTP vs UTP) selon l’environnement électrique de la salle réseau et vérification des contraintes physiques de transmission.',
                'experience' => 'Analyse des contraintes physiques et électriques d’une salle réseau lors de la SAÉ 1.03.',
                'sentiments' => 'À compléter selon ton ressenti lors du TP/SAÉ.',
                'evaluation' => 'À compléter (ce qui a bien fonctionné / points de vigilance).',
                'conclusion' => 'Le choix du blindage et de la longueur de câble conditionne directement la fiabilité de la couche physique.',
                'captures' => [
                    // ['fichier' => 'ac11-01-schema.png', 'legende' => 'Schéma de câblage et contraintes de blindage'],
                ],
                'lien_externe' => '',
            ],
            [
                'code' => 'AC11.02',
                'bloc' => 'RT1',
                'titre' => 'Comprendre l’architecture et les fondements des systèmes numériques, les principes du codage de l’information, des communications et de l’Internet',
                'ressource' => 'R101B',
                'niveau' => 3,
                'contexte' => 'Travaux dirigés et pratiques en ressource R101B sur la représentation binaire/hexadécimale et le fonctionnement en couches (modèle OSI / TCP-IP).',
                'description' => 'Conversion d’adresses IP et de masques en binaire, calcul de plages d’adresses et identification des en-têtes protocolaires.',
                'experience' => 'Exercices de découpage d’adressage et d’analyse de trames en R101B.',
                'sentiments' => 'À compléter.',
                'evaluation' => 'À compléter.',
                'conclusion' => 'Maîtriser le binaire rend le calcul de sous-réseaux beaucoup plus rapide.',
                'captures' => [],
                'lien_externe' => '',
            ],
            [
                'code' => 'AC11.03',
                'bloc' => 'RT1',
                'titre' => 'Configurer les fonctions de base du réseau local',
                'ressource' => 'R101B',
                'niveau' => 4,
                'contexte' => 'Durant la ressource R101B, nous avons eu comme travail de créer un réseau local composé de 4 machines, un serveur DNS et un serveur WEB reliés à un switch et un routeur, connecté à un second réseau symbolisant Internet (routeur FAI, serveur DNS SFR et serveur WEB).',
                'description' => 'La preuve de ma maîtrise repose sur le paramétrage complet de chaque équipement (adressage IPv4 statique, masque, passerelle par défaut, configuration des services WEB et DNS) et la validation de la connectivité de bout en bout via la commande ping vers le réseau externe.',
                'experience' => 'Mise en place complète d’une maquette réseau d’entreprise interconnectée à un réseau simulé de fournisseur d’accès sous Cisco Packet Tracer.',
                'sentiments' => 'Beaucoup d’enthousiasme : j’aime particulièrement configurer les équipements réseau et voir toute l’architecture communiquer.',
                'evaluation' => 'Très positif : l’ensemble des postes accède aux services internes et externes via la passerelle et la résolution DNS fonctionne.',
                'conclusion' => 'Une erreur sur un seul masque ou une passerelle bloque toute communication externe ; la méthode pas-à-pas est essentielle.',
                'captures' => [
                    ['fichier' => 'ac11-03-topologie.png', 'legende' => 'Topologie Packet Tracer : réseau local (jaune) et réseau type FAI (rose)'],
                    ['fichier' => 'ac11-03-ipconfig.png', 'legende' => 'Configuration IPv4 statique, passerelle (10.0.0.128) et DNS (10.0.0.253)'],
                ],
                'lien_externe' => '',
            ],
            [
                'code' => 'AC11.04',
                'bloc' => 'RT1',
                'titre' => 'Maîtriser les rôles et les principes fondamentaux des systèmes d’exploitation afin d’interagir avec ceux-ci pour la configuration et l’administration des réseaux et services fournis',
                'ressource' => 'R101B / R108',
                'niveau' => 3,
                'contexte' => 'Travaux pratiques en R101B et R108 sur l’utilisation du terminal Linux pour inspecter et configurer les interfaces réseau.',
                'description' => 'Utilisation des commandes système pour vérifier la configuration IP, les routes et tester la résolution de noms depuis le shell.',
                'experience' => 'Manipulation des commandes réseau sous environnement Linux.',
                'sentiments' => 'À compléter.',
                'evaluation' => 'À compléter.',
                'conclusion' => 'Le terminal permet un diagnostic beaucoup plus rapide et précis que les interfaces graphiques.',
                'captures' => [],
                'lien_externe' => '',
            ],
            [
                'code' => 'AC11.05',
                'bloc' => 'RT1',
                'titre' => 'Savoir identifier les dysfonctionnements du réseau local',
                'ressource' => 'R101B / SAÉ 1.03',
                'niveau' => 4,
                'contexte' => 'Identification de pannes réseau en TP R101B (erreurs de configuration VLAN/switch) et audit terrain lors de la SAÉ 1.03 (câblage cuivre et couverture Wi-Fi).',
                'description' => 'Démarche méthodique de diagnostic : tests de connectivité ping, capture de trames sous Wireshark, vérification de l’état des ports via les commandes show sur switch Cisco, tests cuivre au CableIQ et audit radio avec AirCheck.',
                'experience' => 'Recherche de pannes sur maquette switch Cisco et mesures terrain cuivre/Wi-Fi en SAÉ 1.03.',
                'sentiments' => 'Très motivant : le diagnostic ressemble à une enquête logique où chaque test élimine une hypothèse.',
                'evaluation' => 'Bonne méthodologie en partant toujours de la couche physique vers la couche logique.',
                'conclusion' => 'Toujours vérifier la couche physique (câble, lien actif) avant de remettre en cause la configuration logique.',
                'captures' => [],
                'lien_externe' => '',
            ],
            [
                'code' => 'AC11.06',
                'bloc' => 'RT1',
                'titre' => 'Installer un poste client, expliquer la mise en place',
                'ressource' => 'R108',
                'niveau' => 3,
                'contexte' => 'Séance de travaux pratiques R108 dédiée au déploiement d’un système d’exploitation client Linux (Ubuntu).',
                'description' => 'Partitionnement, installation complète d’Ubuntu, mise à jour des paquets, gestion des utilisateurs/droits et intégration du poste sur le réseau local.',
                'experience' => 'Installation et paramétrage initial d’une machine cliente sous Ubuntu en R108.',
                'sentiments' => 'À compléter.',
                'evaluation' => 'À compléter.',
                'conclusion' => 'Un poste client bien préparé et documenté facilite sa maintenance future.',
                'captures' => [],
                'lien_externe' => '',
            ],
        ];

        return $this->render('portfolio/competences.html.twig', [
            'competences' => $competences,
        ]);
    }
}
