<?php 

$connect =mysqli_connect("localhost","root","laarif+osb2002","GestionCourses");
if(!$connect){
    echo mysqli_connect_error();
}
$sql="INSERT INTO Equipes (nom_equipe, pays) VALUES 
('Ineos', 'Royaume-Uni'), 
('Groupama-FDJ', 'France'), 
('Jumbo-Visma', 'Pays-Bas');
";
$result = mysqli_query($connect,$sql);

$sql2 = "INSERT INTO Coureurs (nom, prenom, age, id_equipe) VALUES 
('Bernal', 'Egan', 26, 1),
('Thomas', 'Geraint', 37, 1),
('Gaudu', 'David', 27, 2),
('Vingegaard', 'Jonas', 26, 3),
('Roglic', 'Primoz', 34, 3)";
$result2 = mysqli_query($connect,$sql2);
$sql3 = "INSERT INTO Resultats (id_coureur, nom_course, position, temps_minutes) VALUES 
(1, 'Tour de France', 1, 3540),
(4, 'Tour de France', 2, 3545),
(3, 'Tour de France', 4, 3560),
(5, 'Vuelta', 1, 2800),
(2, 'Giro', 3, 3100),
(1, 'Giro', 1, 305";
$result3 = mysqli_query($connect,$sql3);

//1
$req="SELECT age(*) FROM Coureurs BETWEEN 25 and 30";
$age= mysqli_query($connect,$req);
var_dump($age);
//2
$req2="SELECT nom_equipe, Coureurs.nom,
FROM Equipes
JOIN Coureurs ON Coureurs.id_equipe=Equipes.id
WHERE Equipes.nom_equipe=Ineos;
";
$res2= mysqli_query($connect,$req2);

//3
$req3="SELECT nom_equipe, Coureurs.nom,
FROM Equipes
LEFT JOIN Coureurs ON Coureurs.id_equipe=Equipes.id
";
$res3=mysqli_query($connect,$req3);
?>