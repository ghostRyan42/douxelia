<?php

namespace Douxelia\CommerceBot\Intent;

/**
 * Ce que l'admin veut faire, indépendamment de la façon dont il l'a formulé.
 */
enum IntentKind: string
{
    case CreateProduct = 'create_product';
    case ShowMetrics = 'show_metrics';
    case Search = 'search';
    case Suggestions = 'suggestions';
    case Campaign = 'campaign';
    case Help = 'help';
}
