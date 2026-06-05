<?php

require_once 'modelo/alumno.php';
require_once 'modelo/curso.php';

$Curso = new Curso();

$Curso->NombreCurso = "Programacion PHP";
$Curso->Horas = 40;

$Alumno1 = new Alumno("Marcelo", "Maldonado", "41456223");
$Alumno2 = new Alumno("Pedro", "Paredes", "46396113");
$Alumno3 = new Alumno("Cesar", "Borges", "43567335");

$Curso->AgregarAlumno($Alumno1);
$Curso->AgregarAlumno($Alumno2);
$Curso->AgregarAlumno($Alumno3);

$Curso->MostrarCurso();