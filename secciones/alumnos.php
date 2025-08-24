<?php 

include_once '../configuraciones/bd.php';
$conexionBD=BD::crearInstancia();

$accion=isset($_POST['accion'])?$_POST['accion']:'';
$id=isset($_POST['id'])?$_POST['id']:'';
$nombre=isset($_POST['nombre'])?$_POST['nombre']:'';
$apellidos=isset($_POST['apellidos'])?$_POST['apellidos']:'';


$cursos=isset($_POST['cursos'])?$_POST['cursos']:'';
$accion=isset($_POST['accion'])?$_POST['accion']:'';




if ($accion!=""){
    switch ($accion){
        case 'agregar':

             $sql="INSERT INTO alumnos (id, nombre, apellidos) VALUES (NULL,:nombre,:apellidos)";
             $consulta=$conexionBD->prepare($sql);
             $consulta->bindParam(':nombre',$nombre);
             $consulta->bindParam(':apellidos',$apellidos);
             $consulta->execute();

             $idAlumno=$conexionBD->lastInsertId();
               
             foreach ($cursos as $curso) {
             $sql="INSERT INTO alumnos_cursos (id, id_alumno, id_cursos) VALUE (NULL, :id_alumno, :id_cursos)";
             $consulta=$conexionBD->prepare($sql);
             $consulta->bindParam(':id_alumno',$idAlumno);
             $consulta->bindParam(':id_cursos',$curso);
             $consulta->execute();

             }


        
        break;
        case 'seleccionar':
            
            echo "presionaste seleccionar";
           
            $sql="SELECT * FROM alumnos WHERE id=:id";
            $consulta=$conexionBD->prepare($sql);
             $consulta->bindParam(':id',$id);
             $consulta->execute();
             $alumno=$consulta->fetch(PDO::FETCH_ASSOC);

             $nombre=$alumno['nombre'];
             $apellidos=$alumno['apellidos'];

        break;

   }
}
    





$sql="SELECT * FROM alumnos";
$listaAlumnos=$conexionBD->query($sql);
$alumnos=$listaAlumnos->fetchAll(PDO::FETCH_ASSOC);


foreach ($alumnos as $clave => $alumno) {
    $sql="SELECT * FROM cursos WHERE id IN (SELECT id_cursos FROM alumnos_cursos WHERE id_alumno=:id_alumno)";
    $consulta=$conexionBD->prepare($sql);
    $consulta->bindParam(':id_alumno',$alumno['id']);
    $consulta->execute();
    $cursosAlumno=$consulta->fetchAll();
    $alumnos[$clave]['cursos']=$cursosAlumno;
}

$sql="SELECT * FROM cursos";
$listaCursos=$conexionBD->query($sql);
$cursos=$listaCursos->fetchAll();



?>