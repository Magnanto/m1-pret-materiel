<?php

function action_accueil(): void
{
    echo 'action_accueil' .  "\n";
}

function action_liste(): void
{
    echo 'action_liste' .  "\n";
}

function action_detail(int $id): void
{
    echo 'action_detail - ID : ' . $id .  "\n";
}

function action_formulaire(): void
{
    echo 'action_formulaire' .  "\n";
}

function action_enregistrer(): void
{
    echo 'action_enregistrer' .  "\n";
}

function action_retour(int $id): void
{
    echo 'action_retour - ID du prêt : ' . $id .  "\n";
}