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



function obtenirDepartementsSansDoublons(array $listeEmployes): array {
    $departementsUniques = [];

    for ($i = 0; $i < count($listeEmployes); $i++) {
        
        $depPrincipal = $listeEmployes[$i]["departement"];
        if (!in_array($depPrincipal, $departementsUniques)) {
            $departementsUniques[] = $depPrincipal;
        }

        $subs = $listeEmployes[$i]["subordonnes"];
        for ($j = 0; $j < count($subs); $j++) {
            
            $depSub = $subs[$j]["departement"];
            if (!in_array($depSub, $departementsUniques)) {
                $departementsUniques[] = $depSub;
            }
        }
    }

    return $departementsUniques;
}

echo "\n--- Liste des départements uniques ---\n";
$resultat = obtenirDepartementsSansDoublons($employes);

for ($i = 0; $i < count($resultat); $i++) {
    echo "Code : " . $resultat[$i]["code"] . " | Nom : " . $resultat[$i]["nom"] . "\n";
}


?>