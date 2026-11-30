# CCCZ Connect — Architecture

## Principe
CCCZ Connect est la couche opérationnelle interne du CCCZ : informer → affecter → exécuter → suivre → rendre compte.

## Modules
1. Tableau de bord personnalisé
2. Annonces institutionnelles
3. Messagerie interne ciblée par personne/service
4. Activités et calendrier partagé
5. Tâches avec responsable, échéance, statut et validation
6. Documents = **répertoire de liens externes**, jamais un stockage de fichiers : arrêtés, circulaires, lois, rapports, procédures et ressources situés dans Google Drive, site officiel ou autres sources autorisées
7. Annuaire du personnel
8. Alertes opérationnelles
9. Journal d'activité et indicateurs Direction

## Module Documents
Chaque entrée contient : titre, description, catégorie, URL, type de source, niveau d'accès et date de publication. L'application ouvre la source externe dans le navigateur. Exemple : « Arrêté portant organisation du CCCZ » → lien Drive/site officiel. Cela évite les doublons, limite le stockage et facilite la mise à jour de la source originale.

## Gouvernance
Direction : publications officielles et alertes critiques. Responsables : communication de service, tâches et validation. Agents : consultation, accusé de réception, exécution et compte rendu. Administrateur : comptes, droits, audit et configuration.

## Sécurité
HTTPS, authentification individuelle, RBAC côté serveur, CSRF, sessions sécurisées, journalisation, contrôle des URLs autorisées, sauvegardes MySQL. Les liens externes ne doivent jamais recevoir de mots de passe ou données confidentielles dans leurs paramètres.

## Évolution
Phase 1 : PWA + PHP API + MySQL.
Phase 2 : notifications push, recherche, accusés de lecture.
Phase 3 : indicateurs et tableau de bord Direction.
Phase 4 : application native uniquement si un besoin justifie cette évolution.
