<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cadence d'envoi
    |--------------------------------------------------------------------------
    |
    | Nombre d'e-mails par minute. Les envois sont étalés dans la file
    | d'attente à ce rythme : une rafale dépasse le délai d'exécution et
    | dégrade la réputation d'expédition du domaine.
    |
    | À ajuster selon les limites du fournisseur SMTP.
    |
    */

    'rate_per_minute' => (int) env('NEWSLETTER_RATE_PER_MINUTE', 20),

];
