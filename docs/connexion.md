1. Comment est traiter le mot de passe oublier?

# dans le fichier .env du projet:
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=ouedraogoalbert355@gmail.com
MAIL_PASSWORD=null
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="ouedraogoalbert355@gmail.com"
MAIL_FROM_NAME="${Gestion de clinique}"

# explication
MAIL_MAILER=smtp

Définit le "moteur" d'envoi d'email à utiliser.
Laravel supporte plusieurs moteurs :
  - smtp      → envoi via un serveur email (mon cas)
  - sendmail  → via le serveur Linux local
  - mailgun   → service cloud Mailgun
  - log       → écrit dans un fichier log (test)
  - array     → stocke en mémoire (test unitaire)
J'utilise smtp → le plus courant et fiable.

MAIL_HOST=smtp.gmail.com

C'est l'adresse du serveur SMTP de Gmail.
C'est la "porte d'entrée" du bureau de poste Gmail.
Laravel va se connecter à cette adresse pour
déposer vos emails à envoyer.
Chaque fournisseur a le sien :
  - Gmail   → smtp.gmail.com
  - Outlook → smtp.office365.com
  - Yahoo   → smtp.mail.yahoo.com

MAIL_PORT=587

Le port d'entrée sur le serveur Gmail.
587 = port standard SMTP avec STARTTLS.
C'est le "numéro de guichet" chez Gmail
qui accepte les emails avec chiffrement moderne.

MAIL_USERNAME=ouedraogoalbert355@gmail.com

Mon identifiant de connexion chez Gmail.
C'est mon adresse email complète.
Gmail l'utilise pour vérifier que c'est
bien moi qui envoyez les emails.

MAIL_PASSWORD=adgthggertffdert

Mon mot de passe d'application Google
(le code de 16 caractères généré depuis
mon compte Google → Sécurité →
Mots de passe des applications).

MAIL_ENCRYPTION=tls

Le type de chiffrement utilisé pour
sécuriser la communication entre
Laravel et Gmail.
tls = Transport Layer Security
→ Les emails voyagent de manière chiffrée,
  personne ne peut les intercepter.
Options possibles :
  - tls  → chiffrement moderne (votre cas ✅)
  - ssl  → ancien chiffrement (port 465)
  - null → aucun chiffrement (dangereux ❌)

MAIL_FROM_ADDRESS="ouedraogoalbert355@gmail.com"

L'adresse email qui apparaîtra comme
expéditeur dans la boîte de l'utilisateur.
Quand un utilisateur reçoit un email
de réinitialisation de mot de passe,
il verra "De : ouedraogoalbert355@gmail.com"
Doit être identique à MAIL_USERNAME
avec Gmail, sinon Gmail refuse l'envoi.

MAIL_FROM_NAME="${Gestion de clinique}"

Le nom affiché à côté de l'adresse email
dans la boîte de réception de l'utilisateur.
Au lieu de voir juste l'adresse email,
l'utilisateur verra :
"Gestion de clinique <ouedraogoalbert355@gmail.com>"
${...} = syntaxe pour lire une variable
d'environnement dans le .env.
Je pouvais aussi écrire directement :
MAIL_FROM_NAME="Gestion de clinique"