Array
(
    [nombre_hospital] => HOSPITAL COCHABAMBA
    [id_hospital] => 2
    [fecha] => 2019-07-04
    [hora] => 09:38:47
    [num_boleta] => HCBA-00002
    [nombre_completo_paciente] => ALAN  ORTUÑO MOLINA
    [anamnesis_examen_clinico] => AAAAAAAAAAAAAAAAAAAAAAAAAAA
    [examen_complementario] => BBBBBBBBBBBBBBBB
    [diagnostico_principal] => CCCCCCCCCCC DIAGNOSTICO PARA CHUWI
    [diagnostico_relacionado] =>  DIAGNOSTICO 5,  A15.3, TUBERCULOSIS DEL PULMÓN, CONFIRMADA POR MEDIOS NO ESPECIFICADOS                                                                                                                                          
    [tratamiento_inicial] => FFFFFFFFFFFFF  DEBE VOLVER 2 VECES MAS
    [id_usuario_actual] => 2
    [urgencia] => SI
    [interconsulta] => 
    [otros] => 
    [fecha_envio] => 2019-07-04
    [hora_envio] => 09:38:47
    [id_hospital_receptor] => 9
    [subsector] => SEGURO
    [persona_contactada] => 
    [cargo_usuario_receptora] => 
    [fecha_recepcion] => 04-07-2019
    [hora_llegada] => 04:59:22
    [hora_recepcion] => 04:59:22
    [medico_receptor_referencia] => 
    [estado] => AC
    [id_form_referencia] => 19
    [fecha_naciemiento] => 
    [id_paciente] => 81779
)
Array
(
    [dom_actual] => CLIZA
    [genero] => 1
    [hcl_codigo] => 
    [documento_ident] => 
    [nombres] => 
    [paterno] => 
    [materno] => 
    [id_ocupacion] => 
    [fecha_nacimiento] => 
    [nombre_padre] => 
    [nombre_madre] => 
    [departamento] => 
    [provincia] => 
    [municipio] => 
    [sumi] => 
    [fecha_creacion] => 2019-07-04 04:59:22
    [codigo] => 
    [direccion] => 
    [telefono] => 
    [idioma] => 
    [idiomamaterno] => 
    [hc_nivelestudio] => 
    [codestabl] => 
    [id] => 81779
)
Array
(
    [frecuencia_cardiaca] => 123
    [frecuencia_respiratoria] => 5
    [presion_arterial] => 25  MMHG
    [temperatura] => 28
    [peso] => 160.00
    [id] => 6539
    [id_paciente] => 81779
    [nombre_paciente] => ALAN  ORTUÑO MOLINA
    [documento_ident] => 
    [dom_actual] => CLIZA
    [fecha_nacimiento] => 
    [fecha_consulta] => 2019-07-04
    [fecha_signos_vitales] => 2019-07-04
    [dx1] => CCCCCCCCCCC DIAGNOSTICO PARA CHUWI
    [dx2] =>  DIAGNOSTICO 5,  A15.3, TUBERCULOSIS DEL PULMÓN, CONFIRMADA POR MEDIOS NO ESPECIFICADOS                                                                                                                                          
    [hora_inicio] => 09:38:47
    [hora_fin] => 09:38:47
    [id_usuario_salud] => 2
)
Array
(
    [dr_realiza_referencia] => RENE LUIS ACHABA ACHABA
    [nombre] => 
    [paterno] => 
    [materno] => 
    [especialidad_medico] => 
    [documento_ident] => 
)




CREATE TABLE form_contrareferencia
(
  id_form_contrareferencia serial NOT NULL,
  id_hospital integer,
  nombre_hospital character varying(120),
  fecha date,
  hora time without time zone,
  id_paciente integer,
  nombre_completo_paciente character varying(120),
  fecha_naciemiento date,
  dias_internacion integer,
  diagnostico_ingreso1 text,
  diagnostico_ingreso2 text,
  diagnostico_egreso1 text,
  diagnostico_egreso2 text,
  diagnostico_egreso3 text,
  evolucion_complicaciones text,  
  examen_complementario1 text,
  examen_complementario2 text,
  examen_complementario3 text,
  otros_examenes text,  
  tratamiento_realizado text,
  seguimiento_tratamiento text,
  recomendaciones text,
  
  id_hospital_receptor integer,
  municipo text,
  red_servicios text,
  nombre_familiar character varying(150),
  medico_receptor_referencia character varying(150),
  
  CONSTRAINT form_referencia_pk PRIMARY KEY (id_form_referencia),
  CONSTRAINT fk_id_consulta FOREIGN KEY (id_consulta)
      REFERENCES consulta (id) MATCH FULL
      ON UPDATE NO ACTION ON DELETE NO ACTION
)
WITH (
  OIDS=FALSE
);
ALTER TABLE form_referencia
  OWNER TO postgres;

