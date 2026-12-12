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
                'experience' => 'Analyse des contraintes physiques et électriques d’une salle réseau lors de la SAÉ 1.03.',
                'sentiments' => 'À compléter selon ton ressenti lors du TP/SAÉ.',
                'evaluation' => 'À compléter (ce qui a bien fonctionné / points de vigilance).',
                'analyses' => 'a completer',
                'conclusion' => 'Le choix du blindage et de la longueur de câble conditionne directement la fiabilité de la couche physique.',
                'progression' => "a completer",
                'captures' => [
                    // ['fichier' => 'ac11-01-schema.png', 'legende' => 'Schéma de câblage et contraintes de blindage'],
                ],
                'lien_externe' => '',
            ],
            [
                'code' => 'AC11.02',
                'bloc' => 'RT1',
                'titre' => 'Comprendre l’architecture et les fondements des systèmes numériques, les principes du codage de l’information, des communications et de l’Internet ( complété )',
                'ressource' => 'R101B',
                'niveau' => 3,
                'experience' => 'J\'ai analysé des trames réseau sous Wireshark (identification des protocoles et lecture des en-têtes), manipulé l\'adressage IPv6 et découvert Scapy sous Python pour forger et inspecter des paquets en R1.02. En parallèle, j\'ai observé des échanges client-serveur (DHCP, HTTP et ouverture de connexion TCP) en mode simulation sur Cisco Packet Tracer en R1.01B.',
                'sentiments' => 'au début, la lecture brute des trames et le format des adresses IPv6 m\'ont paru assez denses et abstraits, mais avec un peu de revision et l\'application j\'ai vite pu comprendre les echanges et pouvoir comprendre les trames et tout les protocoles qui y sont encapsulés ',
                'evaluation' => 'bilan positif : j\'arrive désormais à repérer les différents protocoles dans une capture et à pouvoir manipuler assez bien scapy vu que j\'ai compris la syntaxe. En revanche, j\'ai eu plus de mal au départ à comprendre la structure et les differentes forme d\'une adresse ipv6',
                'analyses' => 'je me suis appuyé sur les cours et TP de R1.02, le mode simulation de Packet Tracer ainsi que mes bases en Python pour tester l\'envoi de paquets avec Scapy. J\'ai mobilisé mes connaissances sur le principe d\'encapsulation, les modèles en couches (OSI et TCP/IP), l\'adressage IPv4/IPv6 et le fonctionnement des protocoles de transport et d\'application (établissement de connexion TCP en trois temps, DHCP et HTTP)',
                'conclusion' => 'j\'ai compris comment une information est structurée, encapsulée et acheminée d\'une couche à l\'autre sur Internet, et quel rôle précis joue chaque protocole (Ethernet, IPv4/IPv6, TCP) dans la transmission des données',
                'progression' => "m'entraîner à décoder des trames manuellement pour gagner en rapidité, approfondir mes scripts Scapy afin d'automatiser des tests de paquets et puis mieux comprendre l'IPv6",
                'captures' => [
                    ['fichier' => 'AC11.02/scapy.png', 'legende' => 'manipulation de scapy ( creation de paquet, envoi de paquet, sniff de réseau'],
                    ['fichier' => 'AC11.02/wireshark.png', 'legende' => 'Capture de trames via WireShark'],
                    ],
                'lien_externe' => '',
            ],
            [
                'code' => 'AC11.03',
                'bloc' => 'RT1',
                'titre' => 'Configurer les fonctions de base du réseau local ( complété ) ',
                'ressource' => 'R101B',
                'niveau' => 4,
                'experience' => 'j\'ai configuré un réseau avec ses fonctions ( maquette réalisée sur Cisco Packet Tracer en R101B : adressage IPv4, masque, passerelle, câblage et mise en place des services DHCP, DNS et web.) ',
                'sentiments' => 'plutôt simple, il suffisait de le faire plusieurs fois, ca se retient très vite',
                'evaluation' => 'bilan positif, la configuration des adresses ip et des masques est plutôt simple meme si la configuration de la passerelle demande un peu plus d\'attention pour pas choisir la mauvaise adresse',
                'analyses' => 'je me suis basé d\'abord sur le TD ensuite sur l\'interface cisco packet tracer qui est plutôt simple d\'utilisation et intuitive et bien sur sur mes connaissances en adressage ipv4, et en serveur dns web et dhcp',
                'conclusion' => 'j\'ai appris a configurere les fonctions de base voir un peu avancées d\'un réseau local ',
                'progression' => "s'exercer sur cisco packet tracer et developper des connaissances pour pas s'arreter qu'aux fonctions de base",
                'captures' => [
                    ['fichier' => 'AC11.03/packet_tracer.png', 'legende' => 'Topologie Packet Tracer : réseau local (jaune) et réseau type FAI (rose)'],
                    ['fichier' => 'AC11.03/packet_tracer_vlan.png', 'legende' => 'Configuration de VLAN ( 10 20 30 )'],
                ],
                'lien_externe' => '',
            ],
            [
                'code' => 'AC11.04',
                'bloc' => 'RT1',
                'titre' => 'Maîtriser les rôles et les principes fondamentaux des systèmes d’exploitation afin d’interagir avec ceux-ci pour la configuration et l’administration des réseaux et services fournis',
                'ressource' => 'R101B / R108',
                'niveau' => 3,
                'experience' => 'Mise en place complète d’une maquette réseau d’entreprise interconnectée à un réseau simulé de fournisseur d’accès sous Cisco Packet Tracer.',
                'sentiments' => 'Beaucoup d’enthousiasme : j’aime particulièrement configurer les équipements réseau et voir toute l’architecture communiquer.',
                'evaluation' => 'À compléter.',
                'analyses' => 'a completer',
                'conclusion' => 'Le terminal permet un diagnostic beaucoup plus rapide et précis que les interfaces graphiques.',
                'progression' => "a completer",
                'captures' => [],
                'lien_externe' => '',
            ],
            [
                'code' => 'AC11.05',
                'bloc' => 'RT1',
                'titre' => 'Savoir identifier les dysfonctionnements du réseau local',
                'ressource' => 'R101B / SAÉ 1.03',
                'niveau' => 4,
                'experience' => 'Mise en place complète d’une maquette réseau d’entreprise interconnectée à un réseau simulé de fournisseur d’accès sous Cisco Packet Tracer.',
                'sentiments' => 'Beaucoup d’enthousiasme : j’aime particulièrement configurer les équipements réseau et voir toute l’architecture communiquer.',
                'evaluation' => 'Bonne méthodologie en partant toujours de la couche physique vers la couche logique.',
                'analyses' => 'a completer',
                'conclusion' => 'Toujours vérifier la couche physique (câble, lien actif) avant de remettre en cause la configuration logique.',
                'progression' => "a completer",
                'captures' => [],
                'lien_externe' => '',
            ],
            [
                'code' => 'AC11.06',
                'bloc' => 'RT1',
                'titre' => 'Installer un poste client, expliquer la mise en place',
                'ressource' => 'R108',
                'niveau' => 3,
                'experience' => 'Installation et paramétrage initial d’une machine cliente sous Ubuntu en R108.',
                'sentiments' => 'À compléter.',
                'evaluation' => 'À compléter.',
                'analyses' => 'a completer',
                'conclusion' => 'Un poste client bien préparé et documenté facilite sa maintenance future.',
                'progression' => "a completer",
                'captures' => [],
                'lien_externe' => '',
            ],
            [
                'code' => 'AC13.01',
                'bloc' => 'RT3',
                'titre' => 'Utiliser un système informatique et ses outils',
                'ressource' => 'R107',
                'niveau' => 3,
                'experience' => 'dans toutes les ressources l\'utilisation des systemes informatiques est primordial c\'est la base meme de notre travail, nous utilisons differents systemes informatiques et environnements ( linux et windows ), Nous utilisons alors plusieurs outils propre a chacun (le terminal linux, cmd/powershell sur windows ) ou des outils qui peuvent etre utilisé par les deux comme wireshark, virtualbox qui permet lui meme de creer des environnements informatiques. En R1,07 nous avons pu utiliser l\'outil vscode qui est un environnement de code sur windows et nous avons du gerer les extensions et differents fichiers',
                'sentiments' => 'sur cette competence, je suis plutôt a l\'aise, l\'utilisation d\'outil informatique en général m\'est familiere donc pendant les cours la prise en main est très facile',
                'evaluation' => 'bilan positif et bonne maitrise des systemes, des environnement et des outils',
                'analyses' => 'J\'ai mobilisé le savoir que j\'ai acquis a travers les années ainsi que les nouvelles connaissances que j\'ai pu acquérir dans le module R1.08 sur l\'utilisation de Linux',
                'conclusion' => 'j\'ai appris a utiliser un nouveau système informatique tel que linux et utiliser ses differents outils',
                'progression' => "pour progresser j'opterai pour une utilisation plus fréquente de Linux",
                'captures' => [
                    ['fichier' => 'AC13.01/vscode.png', 'legende' => 'Utilisation de l\'outil visual studio sur Windows'],
                    ['fichier' => 'AC13.01/windows_linux.png', 'legende' => 'exemple de partage de fichier entre windows et linux'],
                    ],
                'lien_externe' => '',
            ],
            [
                'code' => 'AC13.02',
                'bloc' => 'RT3',
                'titre' => 'Lire, exécuter, corriger et modifier un programme',
                'ressource' => 'R107',
                'niveau' => 3,
                'experience' => 'dans le module R1.07 on devait tout simplement faire des programmes en langage python et en langage C pour automatiser des taches plus ou moins dur comme un calcul de cycle menstruel, de resolution d\'equation, calcul de vitesse de chute et calcul d\'impots. le but principal était de trouver la meilleur approche pour programmer et surtout comprendre ce qu\'on écrit',
                'sentiments' => 'pour le langage python, je me suis senti a l\'aise car j\'en fais depuis deux ans donc evidemment je preferai commencer par le python. Le langage semblait dur au debut au vu des regles d\'accolades a respecter mais en regardant plus profond je m\'appercois qu\'il y a une ressemblance avec python, je me suis alors basé dessus et ca m\'a permis de mieux comprendre',
                'evaluation' => 'bilan plutôt positif car je m\'en suis bien sorti j\'ai pu faire faire tout les programmes ou presque et valider 90% de tout ce qui est demandé ',
                'analyses' => 'j\'ai utilisé mes connaissances apprises durant la premiere et la terminale en spécialité NSI et également le cours du langage C que nous avons eu',
                'conclusion' => 'j\'ai appris a coder en C et maitriser les principes, la forme et l\'architecture ( boucle, fonction etc ) et ca m\'a permis de plus pratiquer du python',
                'progression' => "pour progresser j'envisage de faire des exercices et des mini-projet personnel en C",
                'captures' => [
                    ['fichier' => 'AC13.02/programme_C.png', 'legende' => 'Exemple programme ( calcul moyenne ) en langage C'],
                    ['fichier' => 'AC13.02/programme_python.png', 'legende' => 'Exemple programme en langage Python'],
                    ],
                'lien_externe' => '',
            ],
        ];

        return $this->render('portfolio/competences.html.twig', [
            'competences' => $competences,
        ]);
    }
    #[Route('/en-savoir-plus', name: 'app_loisirs')]
public function loisirs(): Response
{
    return $this->render('portfolio/loisirs.html.twig');
}
}
