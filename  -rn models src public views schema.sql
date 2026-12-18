[1mdiff --git a/models/Formulaire.php b/models/Formulaire.php[m
[1mindex aab63da..d18b953 100644[m
[1m--- a/models/Formulaire.php[m
[1m+++ b/models/Formulaire.php[m
[36m@@ -5,6 +5,7 @@[m [mnamespace App\models;[m
 use PDO;[m
 use PDOException;[m
 use DateTime;[m
[32m+[m[32muse Flight;[m
 [m
 class Formulaire[m
 {[m
[36m@@ -55,7 +56,7 @@[m [mclass Formulaire[m
         ];[m
     }[m
 [m
[31m-    function verif_nom($nom)[m
[32m+[m[32m    public static function verif_nom($nom)[m
     {[m
         if (!is_string($nom)) {[m
             return false;[m
[36m@@ -69,7 +70,7 @@[m [mclass Formulaire[m
         return $longueur >= 1 && $longueur <= 40;[m
     }[m
 [m
[31m-    function verif_couvert($nbCouvert)[m
[32m+[m[32m    public static function verif_couvert($nbCouvert)[m
     {[m
         if (is_numeric($nbCouvert) && $nbCouvert >= 1 && $nbCouvert <= 50 && is_int(0 + $nbCouvert)) {[m
             return true;[m
[36m@@ -77,7 +78,7 @@[m [mclass Formulaire[m
         return false;[m
     }[m
 [m
[31m-    function verif_disponibilite(string $dateDebut, string $dateFin, int $nbCouvert): bool[m
[32m+[m[32m    public static function verif_disponibilite(string $dateDebut, string $dateFin, int $nbCouvert): bool[m
     {[m
 [m
 [m
[36m@@ -113,7 +114,7 @@[m [mclass Formulaire[m
         return true;[m
     }[m
 [m
[31m-    function verif_menu($menu)[m
[32m+[m[32m    public static function verif_menu($menu)[m
     {[m
         $sql = "SELECT COUNT(*) FROM menus WHERE code = ?";[m
         $st = Flight::db()->prepare($sql);[m
[36m@@ -122,7 +123,7 @@[m [mclass Formulaire[m
         return $count > 0;[m
     }[m
 [m
[31m-    function verif_date($dateDebut, $dateFin, $dateJour)[m
[32m+[m[32m    public static function verif_date($dateDebut, $dateFin, $dateJour)[m
     {[m
         $debut = DateTime::createFromFormat('!Y-m-d', $dateDebut);[m
         $fin = DateTime::createFromFormat('!Y-m-d', $dateFin);[m
