<div align="center">  
  <a href="README.md"   >   TR <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/TR.png" alt="TR" height="20" /></a>  
  <a href="README-EN.md"> | EN <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/US.png" alt="EN" height="20" /></a>  
  <a href="README-CN.md"> | CN <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/CN.png" alt="CN" height="20" /></a>  
  <a href="README-AZ.md"> | AZ <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/AZ.png" alt="AZ" height="20" /></a>  
  <a href="README-DE.md"> | DE <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/DE.png" alt="DE" height="20" /></a>  
  <a href="README-FR.md"> | FR <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/FR.png" alt="FR" height="20" /></a>  
  <a href="README-AR.md"> | SA <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/SA.png" alt="AR" height="20" /></a>  
  <a href="README-NL.md"> | NL <img style="padding-top: 8px" src="https://raw.githubusercontent.com/yammadev/flag-icons/master/png/NL.png" alt="NL" height="20" /></a>  
</div>


# Module complémentaire Domainnameapi.com pour WHMCS

Ce module vous permet de gérer tous les noms de domaine dans WHMCS en utilisant l'API `domainnameapi.com`. Avec ce module, vous pouvez bénéficier des fonctionnalités suivantes :

* Affichage de tous vos noms de domaine
* Synchronisation en masse
* Importation en masse
* Modification en masse des informations de contact
* Modification en masse des serveurs de noms (NS)
* Modification en masse de la confidentialité et du verrouillage de domaine
* Approbation ou refus en masse des transferts entrants et sortants
* Déplacement automatique des renouvellements payés chez d'autres registrars vers Domain Name API
* Affichage des mouvements du solde
* Affichage des problèmes de connexion et de synchronisation en haut de la page

## 📦 Téléchargement — utilisez toujours les Releases !

⬇️ **Téléchargez ici la dernière version testée : https://github.com/domainreseller/dna-extended/releases/latest**

> ⚠️ N'utilisez **pas** le bouton vert **Code → Download ZIP** — il télécharge la branche de développement brute. Les paquets de release sont versionnés, testés et prêts pour la production.

Exigences
---------

* WHMCS 7.0 ou supérieur
* PHP 7.4 ou supérieur (Extension Curl activée)
* Module d'enregistrement domainnameapi activé et configuré

Installation
-----------

1. Téléchargez les fichiers téléchargés dans le répertoire principal de votre serveur WHMCS (ils doivent être placés dans le dossier whmcs_directory/modules/Addons/dnaextended).
2. Connectez-vous à l'administration de WHMCS.
3. Accédez à Configuration > Modules complémentaires (ou Configuration > Eklenti Modülleri avant WHMCS 8.0).
4. Vous verrez le module DNA Extended. Activez-le et sélectionnez le groupe d'administrateurs auxquels vous souhaitez accorder des autorisations.

## 🔑 Identifiants API — Reseller ID et API Key

L'addon utilise les identifiants configurés dans le module registrar `domainnameapi`. Saisissez-y votre Reseller ID (un UUID au format `xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx`) dans le champ **Reseller ID** et votre API Key dans le champ **API Key**.

> 💡 Vous trouverez votre **Reseller ID** et votre **API Key** dans votre panneau DomainNameAPI, section **Paramètres API**.
> ⚠️ Ce sont des **identifiants API** — vos identifiants de connexion au panneau ne fonctionneront **pas** ici.

Configurations
--------------

1. Dans la barre de menu de gauche, sélectionnez "Addons" et cliquez sur "DNA Extended".
2. Cliquez sur "Paramètres".
3. Pour assurer le bon fonctionnement du système, tous vos noms de domaine doivent être synchronisés régulièrement. Configurez les paramètres Cron comme indiqué. (La configuration du Cron peut varier en fonction des exigences du système. [Configuration du Cron cPanel](https://www.youtube.com/watch?v=t5mjWGegE-g) | [Configuration du Cron Plesk](https://www.youtube.com/watch?v=ur1_ua9TMXs))
4. Cliquez sur "Cron Manual Run" pour synchroniser tous vos noms de domaine une fois.

Utilisation
----------

### Affichage et filtrage de tous les noms de domaine

- Cliquez sur le bouton "Tous les domaines" pour afficher tous vos noms de domaine.
- Vous pouvez effectuer une recherche et filtrer en fonction de leur statut.
- Cliquez sur la case à cocher en haut pour sélectionner une action, ou cliquez sur le bouton correspondant à gauche.
- Confirmez l'action.

### Importation en masse de noms de domaine

- Cliquez sur le bouton "Importer" pour accéder à la page d'importation de vos noms de domaine.
- Cette fonctionnalité n'est disponible que pour les noms de domaine dans WHMCS qui n'ont pas encore été transférés à un utilisateur.
- Sur la page affichée, sélectionnez le client correspondant à chaque nom de domaine.
- Confirmez l'action.

### Synchronisation entre les noms de domaine

- Lorsque vous cliquez sur le bouton "Synchroniser", les informations du nom de domaine correspondant sont mises à jour à la fois dans le panneau DNA et dans WHMCS. Si le nom de domaine ne correspond pas, seule la synchronisation dans DNA est effectuée.
- Les noms de domaine correspondants sont synchronisés dans WHMCS avec les informations "Registrar, Date d'expiration et Statut".

### Modification en masse des informations de contact des noms de domaine

- Sélectionnez les noms de domaine pour lesquels vous souhaitez modifier les informations de contact.
- Entrez les nouvelles informations de contact et sélectionnez le bloc qui doit correspondre au titulaire.
- Confirmez l'action.

### Modification en masse des serveurs de noms (NS) des noms de domaine

- Sélectionnez les noms de domaine pour lesquels vous souhaitez effectuer des modifications des serveurs de noms (NS).
- Entrez les nouveaux serveurs de noms.
- Confirmez l'action.

### Modification en masse de la confidentialité et du verrouillage de domaine

- Sélectionnez les noms de domaine pour lesquels vous souhaitez effectuer des modifications de confidentialité et de verrouillage de domaine.
- Entrez les nouvelles valeurs.
- Confirmez l'action.

### Approbation ou refus en masse des transferts entrants et sortants des noms de domaine

- Sélectionnez les noms de domaine pour lesquels vous souhaitez approuver ou refuser les transferts entrants et sortants.
- Confirmez l'action.

### Déplacer les noms de domaine vers Domain Name API lors du renouvellement

Lorsqu'un client paie le renouvellement d'un nom de domaine géré par un autre registrar, le module ne le renouvelle pas sur place mais le transfère vers Domain Name API. Le transfert prolonge le nom de domaine d'un an : le client ne paie donc qu'un seul renouvellement. La fonction est **désactivée** par défaut.

1. Ouvrez l'onglet « Domain Move ».
2. Saisissez les noms des modules registrar d'origine, séparés par des virgules.
3. Indiquez le nombre minimal de jours restants avant l'expiration (15 par défaut, 0 est possible) et les extensions.
4. Si vous le souhaitez, choisissez d'abord le mode « Test » : rien n'est exécuté, seul le journal d'activité de WHMCS est renseigné.
5. Passez le mode sur « On » et enregistrez.

- Les noms de domaine qui **ne remplissent pas les critères** sont renouvelés normalement chez l'ancien registrar et la raison figure dans la liste. Les extensions `.tr`, les renouvellements de plusieurs années et les enregistrements de moins de 60 jours ne sont pas déplacés.
- **En cas de problème**, le nom de domaine n'est pas renouvelé automatiquement : il attend votre décision. Depuis la liste, vous pouvez relancer le déplacement, renouveler chez l'ancien registrar ou fermer l'entrée. Vérifiez les noms de domaine en attente avant leur expiration.

> ⚠️ Le cron de WHMCS doit être actif. Les frais de transfert sont débités de votre solde Domain Name API.

#### Comment fonctionne le transfert ?

1. **Le client paie le renouvellement.** Le module intervient et **aucune** demande de renouvellement n'est envoyée à l'ancien registrar. Le nom de domaine est mis en file d'attente et sa date d'expiration ne change pas.
2. **Préparation chez l'ancien registrar.** À l'exécution du cron de WHMCS, le verrou de transfert est levé, la confidentialité (si elle est active) est désactivée et le code de transfert (EPP) est demandé.
3. **Le transfert démarre.** Si le code est valide, le transfert est lancé chez Domain Name API. Dans WHMCS, le registrar devient `domainnameapi` et le statut `Pending Transfer`.
4. **Le transfert est suivi.** Son statut est vérifié toutes les 6 heures environ. Il peut durer quelques jours en raison du délai d'approbation de l'ancien registrar.
5. **Le transfert se termine.** Le statut devient `Active`, la date d'expiration est reprise de Domain Name API (prolongée d'un an), et le verrou, ainsi que la confidentialité si elle était active, sont réactivés.

**Exemple:**

| Étape | Registrar | Date d'expiration |
|---|---|---|
| Avant le paiement | ancien registrar | 07/01/2027 |
| Payé, en attente | ancien registrar | 07/01/2027 |
| Transfert en cours | domainnameapi | 07/01/2027 |
| Terminé | domainnameapi | **07/01/2028** |

- **Si le code de transfert est introuvable** ou invalide, vous pouvez le saisir vous-même dans la liste.
- **Si le transfert ne démarre pas ou est annulé**, le nom de domaine revient à l'ancien registrar dans WHMCS, il est de nouveau verrouillé, vous êtes averti et il attend votre décision.
- Les noms de domaine qui utilisent les serveurs de noms de l'ancien registrar ne sont pas déplacés, afin d'éviter une interruption ; la décision vous revient. Le module ne les reconnaît de lui-même que s'ils contiennent le nom du module ; saisissez les autres dans le réglage « Do not move domains whose nameserver contains ».

### Mouvements du solde

- L'onglet du solde et des paiements affiche votre solde et les derniers mouvements, 10 par page.

### Bandeau des problèmes

- Si Domain Name API est injoignable, si votre adresse IP n'est pas autorisée, si la liste des domaines ne peut pas être actualisée ou si un déplacement attend votre décision, le haut de la page indique la raison et la marche à suivre.
