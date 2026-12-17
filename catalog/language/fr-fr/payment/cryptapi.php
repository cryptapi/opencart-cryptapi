<?php

// Text
$_['text_title'] = 'Payer en crypto';
$_['text_legend'] = 'Payer en cryptomonnaie';
$_['text_basket'] = 'Panier';
$_['text_checkout'] = 'Commander';
$_['text_success'] = 'Succès';
$_['text_shipping'] = 'Livraison';
$_['text_copy'] = 'COPIER';
$_['text_copied'] = 'COPIÉ !';
$_['text_processing'] = 'Traitement...';
$_['text_paywith'] = 'Payer avec';
$_['text_notice'] = 'Avis';
$_['text_moment'] = 'un instant';
$_['error_payment']  = 'Erreur de paiement : %s !';
$_['value_minim']  = 'Valeur trop basse, le minimum est';
$_['error_coin']  = 'Aucune cryptomonnaie sélectionnée pour le paiement';
$_['error_apikey']  = 'Informations du propriétaire de la boutique insuffisantes pour le paiement';
$_['error_adress']  = 'Cette cryptomonnaie ne peut pas être utilisée pour le paiement pour le moment';
$_['error_conversion']  = 'Impossible de déterminer le montant du paiement pour le moment, veuillez réessayer.';

$_['button_pay'] = 'Payer maintenant';
$_['text_fee'] = 'Frais';
$_['error_request'] = 'Impossible de lancer le paiement. Veuillez réessayer.';
$_['text_status_offline'] = 'Impossible de vérifier l\'état de votre paiement pour le moment. Si vous avez déjà payé, votre paiement sera tout de même pris en compte. Gardez cette page ouverte ou actualisez-la dans un instant.';

$_['branding_logo'] = '<img src="' . HTTP_SERVER . 'image/catalog/cryptapi/payment_success.png" alt="cryptapi" style="width:122px;" />';
$_['wallet_text'] = 'PORTEFEUILLE';

$_['qrcode_button_noamount_text'] = 'ADRESSE';
$_['qrcode_button_amount_text'] = 'AVEC MONTANT';
$_['qrcode_alt_value_text'] = 'QR code avec valeur';
$_['qrcode_alt_text'] = 'QR code sans valeur';
$_['qrcode_alt_show_text'] = 'Afficher le QR code sans valeur';
$_['qrcode_alt_show_value_text'] = 'Afficher le QR code avec valeur';

$_['payment_notification'] = 'Jusqu\'à présent, vous avez envoyé %1s. Veuillez envoyer un nouveau paiement pour compléter la commande, comme demandé ci-dessus';
$_['notification_remaining'] = 'Pour des raisons techniques, le montant minimum pour chaque transaction est %1s ; nous avons donc ajusté la valeur en y ajoutant le restant.';

$_['text_payment_prompt'] = 'Veuillez finaliser votre paiement à l’aide des informations ci-dessous.';
$_['text_min_amount'] = 'Montant minimum par transaction : %s';
$_['text_exchange_fee'] = 'Remarque : Si vous utilisez une plateforme d’échange, veuillez ajouter les frais de celle-ci au montant envoyé. Les plateformes d’échange déduisent généralement les frais du montant envoyé.';
$_['payment_confirmed_text'] = 'Votre paiement a été confirmé !';
$_['payment_order_cancelled'] = 'Commande annulée faute de paiement.';
$_['waiting_payment_text'] = 'En attente du paiement';
$_['waiting_network_confirmation_text'] = 'En attente de la confirmation du réseau';
$_['payment_confirmed_simple_text'] = 'Paiement confirmé';
$_['payment_being_processed'] = 'Votre paiement est en cours de traitement';
$_['processing_blockchain'] = 'Le traitement peut prendre un certain temps selon la blockchain.';
$_['order_cancelled_minute'] = 'La commande sera annulée dans moins d\'une minute.';
$_['order_value_refresh'] = 'Le taux de conversion %1s sera mis à jour dans';
$_['order_valid_time'] = 'Cette commande est valable pendant <strong><span class="ca_cancel_timer" data-timestamp="%1s">%2s</span></strong>';

$_['table_time'] = 'TEMPS';
$_['table_value_paid'] = 'VALEUR PAYÉE';
$_['table_fiat_value'] = 'VALEUR FIAT';

$_['order_subject'] = 'Nouvelle commande %1$s. Veuillez envoyer un paiement en %2$s';
$_['order_greeting'] = 'Bonjour. La commande %1$s a été créée avec succès et une adresse de paiement a été générée pour la cryptomonnaie %2$s.';
$_['order_send_payment'] = 'Pour compléter votre commande ou vérifier le statut du paiement, utilisez le bouton ci-dessous :';
