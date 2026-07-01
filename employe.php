<?php

$employes = [
    [
        "matricule" => "m001",
        "nom" => "Diop",
        "prenom" => "Ibrahima",
        "departement" => [
            "code" => "1235",
            "nom" => "Informatique"
        ],
        "subordonnes" => [
            [
                "matricule" => "mP004",
                "nom" => "Sarr",
                "prenom" => "Aminata",
                "departement" => [
                    "code" => "900",
                    "nom" => "Informatique"
                ],
                "subordonnes" => [] 
            ]
        ]
    ],
    [
        "matricule" => "m002",
        "nom" => "Ndiaye",
        "prenom" => "Fatou",
        "departement" => [
            "code" => "4567",
            "nom" => "Ressources Humaines"
        ],
        "subordonnes" => [
            [
                "matricule" => "m005",
                "nom" => "Fall",
                "prenom" => "Moussa",
                "departement" => [
                    "code" => "1111",
                    "nom" => "Ressources Humaines"
                ],
                "subordonnes" => []
            ]
        ]
    ],
    [
        "matricule" => "m003",
        "nom" => "Gueye",
        "prenom" => "Abdou",
        "departement" => [
            "code" => "2222",
            "nom" => "Marketing"
        ],
        "subordonnes" => [] 
    ]
];



function obtenirDepartementsSansDoublons(array $listeEmployes): array
{
    $departementsUniques = [];

    for ($i = 0; $i < count($listeEmployes); $i++) {

        $existe = false;

        for ($j = 0; $j < count($departementsUniques); $j++) {

            if ($departementsUniques[$j]["nom"] == $listeEmployes[$i]["departement"]["nom"]) {
                $existe = true;
                break;
            }
        }

        if ($existe == false) {
            $departementsUniques[] = $listeEmployes[$i]["departement"];
        }

        $subordonnes = $listeEmployes[$i]["subordonnes"];

        for ($k = 0; $k < count($subordonnes); $k++) {

            $existe = false;

            for ($l = 0; $l < count($departementsUniques); $l++) {

                if ($departementsUniques[$l]["nom"] == $subordonnes[$k]["departement"]["nom"]) {
                    $existe = true;
                    break;
                }
            }

            if ($existe == false) {
                $departementsUniques[] = $subordonnes[$k]["departement"];
            }
        }
    }

    return $departementsUniques;
}


?>