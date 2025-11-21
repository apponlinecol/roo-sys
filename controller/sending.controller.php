<?php

class ControllerSending{
    static public function ctrInvoice ( $ids ){

        $company = ModelsGeneral::mdlRecord( 'single', 'company', ['id'=>1] );
        $template = ModelsGeneral::mdlRecord( 'single', 'template', ['id'=>1] );
        
        $sale = ModelsGeneral::mdlRecord('single','sales',['id'=>$ids]);

        $references = json_decode( $sale['products'], true );
        $customer = ModelsGeneral::mdlRecord('single','customer',['id'=>$sale['client_id']]);

        $dateCredit = date('Y-m-d', strtotime($sale['balance'] == 0 ? $sale['created'] : '+1 month ' . $sale['created']));

        $subtotal = 0; foreach ( $references as $key => $row ){ $subtotal += round( ( ( $row['pri'] / (1+($row['tax']/100)) ) * $row['can'] ) ,2) ; };
        $subdto = round($sale['total'] / 1.19 ,2) ;
        $totdis = $subtotal - $subdto ;

        $dinamic=[]; $taxtotal=0; $basetotal=0;

        foreach ( $references as $key => $row ){
            $price      = round( $row['pri'] / (1 + ($row['tax'] / 100)) ,2 ) ;
            $totnet     = $price * $row['can'] ;
            $prop       = $totnet / $subtotal ;
            $disval     = $prop * $totdis ;
            $disper     = round( $disval / $totnet,2) ;
            $distot     =  round($totnet * $disper,2) ;
            $base       = $totnet - $distot ;
            $basetotal +=  $base  ;
            $taxtot   = round($base * 0.19,2) ;
            $taxtotal += $taxtot ;

            $item = [
                'ITE' => [
                    'ITE_1' => $key+1,
                    'ITE_3' => $row['can'],
                    'ITE_4' => 'NAR',
                    'ITE_5' => $totnet - $distot ,
                    'ITE_6' => 'COP',
                    'ITE_7' => $price,
                    'ITE_8' => 'COP',
                    'ITE_11' => $row['pro'],
                    'ITE_18' => '999',
                    'ITE_19' => $totnet - $distot ,
                    'ITE_20' => 'COP',
                    'ITE_21' => $base + $taxtot,
                    'ITE_22' => 'COP',
                    'ITE_27' => $row['can'],
                    'ITE_28' => 'NAR',
                    'ITE_30' => $distot,
                    'ITE_32' => $taxtot,
                    'IAE' => [
                        'IAE_1' => $row['ref'],
                        'IAE_2' => '999',
                    ],
                    'TII' => [
                        'TII_1' => $taxtot,
                        'TII_2' => 'COP',
                        'TII_3' => 'false',
                        'IIM' => [
                            'IIM_1' => '01',
                            'IIM_2' => $taxtot,
                            'IIM_3' => 'COP',
                            'IIM_4' => $base,
                            'IIM_5' => 'COP',
                            'IIM_6' => '19',
                        ]
                    ]
                ]
            ];
            if ( $sale['dto'] !== '0' ) {
                $item['ITE']['IDE'] = [
                    'IDE_1' => 'false',
                    'IDE_2' => $distot,
                    'IDE_3' => 'COP',
                    'IDE_6' => $disper*100,
                    'IDE_7' => $totnet,
                    'IDE_8' => 'COP'
                ];
            }
            $dinamic[] = $item;
        };

        $discount = [];
        if( $sale['dto'] != 0 ){
            $disper = ( $totdis / $subtotal )*100;
            $discount[] = [
                'DSC' => [
                    'DSC_1' => 'false',
                    'DSC_2' => round($disper,2),
                    'DSC_3' => round($totdis,2),
                    'DSC_4' => 'COP',
                    'DSC_7' => round($subtotal,2),
                    'DSC_8' => 'COP',
                    'DSC_10' => 1,
                ]
            ];
        }

        $impuestos = [
            'TIM_1' => 'false',
            'TIM_2' => round( $taxtotal , 2),
            'TIM_3' => 'COP',
            'IMP' => [
                'IMP_1' => '01',
                'IMP_2' => round($basetotal,2),
                'IMP_3' => 'COP',
                'IMP_4' => round( $taxtotal , 2),
                'IMP_5' => 'COP',
                'IMP_6' => '19',
            ],
        ];

        $simple[] = [
            'ENC' => [
                'ENC_1' => 'INVOIC',
                'ENC_2' => $company['EMI_2_numero_identificacion'],
                'ENC_3' => $customer['document'],
                'ENC_4' => $company['ENC_4_version_ubl'],
                'ENC_5' => $company['ENC_5_version_dian'],
                'ENC_6' => $company['ICC_9_prefijo_facturacion_autorizado'].$sale['sales'],
                'ENC_7' => substr($sale['created'],0,10),
                'ENC_8' => substr($sale['created'],11,9).'-05:00',
                'ENC_9' => '01',
                'ENC_10' => 'COP',
                'ENC_15' => count( $references ),
                'ENC_16' => $dateCredit,
                'ENC_20' => $company['ENC_20_ambiente_trabajo'],
                'ENC_21' => $company['ENC_21_tipo_operacion'],
            ],
            'EMI' => [
                'EMI_1' => $company['EMI_1_tipo_identificacion'],
                'EMI_2' => $company['EMI_2_numero_identificacion'],
                'EMI_3' => $company['EMI_3_tipo_documento_identificacion'],
                'EMI_4' => $company['EMI_4_regimen'],
                'EMI_6' => $company['EMI_6_razon_social'],
                'EMI_7' => $company['EMI_7_nombre_comercial'],
                'EMI_10' => $company['EMI_10_direccion'],
                'EMI_11' => $company['EMI_11_departamento'],
                'EMI_13' => $company['EMI_13_ciudad_municipio'],
                'EMI_14' => $company['EMI_14_codigo_postal'],
                'EMI_15' => $company['EMI_15_codigo_pais'],
                'EMI_18' => $company['EMI_10_direccion'],
                'EMI_19' => $company['EMI_19_nombre_departamento'],
                'EMI_21' => $company['EMI_21_nombre_pais'],
                'EMI_22' => $company['EMI_22_digito_verificacion'],
                'EMI_23' => $company['EMI_23_codigo_municipio'],
                'EMI_24' => $company['EMI_24_nombre_registrado_rut'],
                'TAC' => [
                    'TAC_1' => 'R-99-PN',
                ],
                'DFE' => [
                    'DFE_1' => $company['EMI_23_codigo_municipio'],
                    'DFE_2' => $company['EMI_11_departamento'],
                    'DFE_3' => $company['EMI_15_codigo_pais'],
                    'DFE_4' => $company['EMI_14_codigo_postal'],
                    'DFE_5' => $company['EMI_21_nombre_pais'],
                    'DFE_6' => $company['EMI_19_nombre_departamento'],
                    'DFE_7' => $company['EMI_13_ciudad_municipio'],
                    'DFE_8' => $company['EMI_10_direccion'],
                ],
                'ICC' => [
                    'ICC_1' => $company['ICC_1_numero_matricula_mercantil'],
                    'ICC_9' => $company['ICC_9_prefijo_facturacion_autorizado'],
                ],
                'CDE' => [
                    'CDE_1' => $company['CDE_1_tipo_contacto'],
                    'CDE_2' => $company['CDE_2_nombre_contacto'],
                    'CDE_3' => $company['CDE_3_telefono_contacto'],
                    'CDE_4' => $company['CDE_4_correo_contacto'],
                ],
                'GTE' => [
                    'GTE_1' => '01',
                    'GTE_2' => 'IVA',
                ]
            ],
            'ADQ' => [
                'ADQ_1' => $customer['person'],
                'ADQ_2' => $customer['document'],
                'ADQ_3' => $customer['type_id'],
                'ADQ_4' => $customer['regime'],
                'ADQ_6' => $customer['business_name'].' '.$customer['business_surname'],
                'ADQ_7' => $customer['tradename'],
                'ADQ_8' => $customer['business_name'].' '.$customer['business_surname'],
                'ADQ_10' => $customer['address'],
                'ADQ_11' => $customer['departamen_code'],
                'ADQ_13' => $customer['city'],
                'ADQ_14' => $customer['postal_code'],
                'ADQ_15' => 'CO',
                'ADQ_19' => $customer['departament_name'],
                'ADQ_21' => 'COLOMBIA',
                'ADQ_22' => $customer['code_document'],
                'ADQ_23' => $customer['municipal_code'],
                'TCR' => [
                    'TCR_1' => $customer['tax_responsibilities'],
                ],
                'ILA' => [
                    'ILA_1' => $customer['business_name'].' '.$customer['business_surname'],
                    'ILA_2' => $customer['document'],
                    'ILA_3' => $customer['type_id'],
                    'ILA_4' => $customer['code_document'],
                ],
                'DFA' => [
                    'DFA_1' => 'CO',
                    'DFA_2' => $customer['departamen_code'],
                    'DFA_3' => $customer['postal_code'],
                    'DFA_4' => $customer['municipal_code'],
                    'DFA_5' => 'COLOMBIA',
                    'DFA_6' => $customer['departament_name'],
                    'DFA_7' => $customer['city'],
                    'DFA_8' => $customer['address'],
                ],
                'CDA' => [
                    'CDA_1' => '1',
                    'CDA_2' => $customer['person_charge'],
                    'CDA_3' => $customer['person_phone'],
                    'CDA_4' => $customer['mail'],
                ],
                'GTA' => [
                    'GTA_1' => '01',
                    'GTA_2' => 'IVA',
                ]
            ],
            'DRF' => [
                'DRF_1' => $company['DRF_1_numero_autorizacion_dian'],
                'DRF_2' => $company['DRF_2_fecha_inicio'],
                'DRF_3' => $company['DRF_3_fech_fin'],
                'DRF_4' => $company['ICC_9_prefijo_facturacion_autorizado'],
                'DRF_5' => $company['DRF_5_rango_minimo'],
                'DRF_6' => $company['DRF_6_rango_maximo'],
            ],
            'MEP' => [
                'MEP_1' => '10',
                'MEP_2' => '1',
                'MEP_3' => $dateCredit,
            ],
            'TOT' => [
                'TOT_1'  => $basetotal,
                'TOT_2'  => 'COP',
                'TOT_3'  => round($basetotal,2),
                'TOT_4'  => 'COP',
                'TOT_5'  => $basetotal+$taxtotal,
                'TOT_6'  => 'COP',
                'TOT_7'  => $basetotal+$taxtotal,
                'TOT_8'  => 'COP',
                'TOT_10' => 'COP'
            ],
            'TIM' => $impuestos
        ];
        $data = array_merge( $simple, $dinamic );
        /* xml_file( $data, $template['ftech_status'], $ids, 'FACTURA' ); */
    }
    /* static public function ctrCreditNote ( $credit_note_id ){

        if( isset( $credit_note_id ) ){

            $company = ModelsGeneral::mdlRecord('single','company','where id = 1');
            $template = ModelsGeneral::mdlRecord('single','general_system','where id = 1');
            $sale = ModelsGeneral::mdlRecord('single','sale','where id ='.$credit_note_id);


            $references = json_decode( $sale['products'], true );
            $customer = ModelsGeneral::mdlRecord('single','customer','where id ='.$sale['customer_id']);

            $due_date= date('Y-m-d', strtotime($sale['created'] .'7 day')) ;

            $sale['balance'] == 0 ?
                $dateCredit = substr($sale['created'],0,10) :
                $dateCredit = date("Y-m-d",strtotime($sale['created']."+ 1 month"));

            $subtotal = 0; foreach ( $references as $key => $row ){ $subtotal += round( ( ( $row['pri'] / (1+($row['tax']/100)) ) * $row['can'] ) ,2) ; };
            $subdto = round($sale['total'] / 1.19 ,2) ;
            $totdis = $subtotal - $subdto ;

            $dinamic=[]; $taxtotal=0; $basetotal=0;

            foreach ( $references as $key => $row ){
                $price      = round( $row['pri'] / (1 + ($row['tax'] / 100)) ,2 ) ;
                $totnet     = $price * $row['can'] ;
                $prop       = $totnet / $subtotal ;
                $disval     = $prop * $totdis ;
                $disper     = round( $disval / $totnet,2) ;
                $distot     =  round($totnet * $disper,2) ;
                $base       = $totnet - $distot ;
                $basetotal +=  $base  ;
                $taxtot   = round($base * 0.19,2) ;
                $taxtotal += $taxtot ;

                $item = [
                    'ITE' => [
                        'ITE_1' => $key+1,
                        'ITE_3' => $row['can'],
                        'ITE_4' => 'NAR',
                        'ITE_5' => $totnet - $distot ,
                        'ITE_6' => 'COP',
                        'ITE_7' => $price,
                        'ITE_8' => 'COP',
                        'ITE_11' => $row['pro'],
                        'ITE_18' => '999',
                        'ITE_19' => $totnet - $distot ,
                        'ITE_20' => 'COP',
                        'ITE_21' => $base + $taxtot,
                        'ITE_22' => 'COP',
                        'ITE_27' => $row['can'],
                        'ITE_28' => 'NAR',
                        'ITE_30' => $distot,
                        'ITE_32' => $taxtot,
                        'IAE' => [
                            'IAE_1' => $row['ref'],
                            'IAE_2' => '999',
                        ],
                        'TII' => [
                            'TII_1' => $taxtot,
                            'TII_2' => 'COP',
                            'TII_3' => 'false',
                            'IIM' => [
                                'IIM_1' => '01',
                                'IIM_2' => $taxtot,
                                'IIM_3' => 'COP',
                                'IIM_4' => $base,
                                'IIM_5' => 'COP',
                                'IIM_6' => '19',
                            ]
                        ]
                    ]
                ];
                if ( $sale['dto'] !== '0' ) {
                    $item['ITE']['IDE'] = [
                        'IDE_1' => 'false',
                        'IDE_2' => $distot,
                        'IDE_3' => 'COP',
                        'IDE_6' => $disper*100,
                        'IDE_7' => $totnet,
                        'IDE_8' => 'COP'
                    ];
                }
                $dinamic[] = $item;
            };

            $discount = [];
            if( $sale['dto'] != 0 ){
                $disper = ( $totdis / $subtotal )*100;
                $discount[] = [
                    'DSC' => [
                        'DSC_1' => 'false',
                        'DSC_2' => round($disper,2),
                        'DSC_3' => round($totdis,2),
                        'DSC_4' => 'COP',
                        'DSC_7' => round($subtotal,2),
                        'DSC_8' => 'COP',
                        'DSC_10' => 1,
                    ]
                ];
            }

            $impuestos = [
                'TIM_1' => 'false',
                'TIM_2' => round( $taxtotal , 2),
                'TIM_3' => 'COP',
                'IMP' => [
                    'IMP_1' => '01',
                    'IMP_2' => round($basetotal,2),
                    'IMP_3' => 'COP',
                    'IMP_4' => round( $taxtotal , 2),
                    'IMP_5' => 'COP',
                    'IMP_6' => '19',
                ],
            ];

            $simple[] = [
                'ENC' => [
                    'ENC_1' => 'NC',
                    'ENC_2' => $company['EMI_2_numero_identificacion'],
                    'ENC_3' => $customer['document'],
                    'ENC_4' => $company['ENC_4_version_ubl'],
                    'ENC_5' => $company['ENC_5_version_dian'],
                    'ENC_6' => 'NC'.$sale['credit_note'],
                    'ENC_7' => substr($sale['created'],0,10),
                    'ENC_8' => substr($sale['created'],11,9).'-05:00',
                    'ENC_9' => '01',
                    'ENC_10' => 'COP',
                    'ENC_15' => count( $references ),
                    'ENC_16' => $dateCredit,
                    'ENC_20' => $company['ENC_20_ambiente_trabajo'],
                    'ENC_21' => $company['ENC_21_tipo_operacion'],
                ],
                'EMI' => [
                    'EMI_1' => $company['EMI_1_tipo_identificacion'],
                    'EMI_2' => $company['EMI_2_numero_identificacion'],
                    'EMI_3' => $company['EMI_3_tipo_documento_identificacion'],
                    'EMI_4' => $company['EMI_4_regimen'],
                    'EMI_6' => $company['EMI_6_razon_social'],
                    'EMI_7' => $company['EMI_7_nombre_comercial'],
                    'EMI_10' => $company['EMI_10_direccion'],
                    'EMI_11' => $company['EMI_11_departamento'],
                    'EMI_13' => $company['EMI_13_ciudad_municipio'],
                    'EMI_14' => $company['EMI_14_codigo_postal'],
                    'EMI_15' => $company['EMI_15_codigo_pais'],
                    'EMI_18' => $company['EMI_10_direccion'],
                    'EMI_19' => $company['EMI_19_nombre_departamento'],
                    'EMI_21' => $company['EMI_21_nombre_pais'],
                    'EMI_22' => $company['EMI_22_digito_verificacion'],
                    'EMI_23' => $company['EMI_23_codigo_municipio'],
                    'EMI_24' => $company['EMI_24_nombre_registrado_rut'],
                    'TAC' => [
                        'TAC_1' => 'R-99-PN',
                    ],
                    'DFE' => [
                        'DFE_1' => $company['EMI_23_codigo_municipio'],
                        'DFE_2' => $company['EMI_11_departamento'],
                        'DFE_3' => $company['EMI_15_codigo_pais'],
                        'DFE_4' => $company['EMI_14_codigo_postal'],
                        'DFE_5' => $company['EMI_21_nombre_pais'],
                        'DFE_6' => $company['EMI_19_nombre_departamento'],
                        'DFE_7' => $company['EMI_13_ciudad_municipio'],
                        'DFE_8' => $company['EMI_10_direccion'],
                    ],
                    'ICC' => [
                        'ICC_1' => $company['ICC_1_numero_matricula_mercantil'],
                        'ICC_9' => $company['ICC_9_prefijo_facturacion_autorizado'],
                    ],
                    'CDE' => [
                        'CDE_1' => $company['CDE_1_tipo_contacto'],
                        'CDE_2' => $company['CDE_2_nombre_contacto'],
                        'CDE_3' => $company['CDE_3_telefono_contacto'],
                        'CDE_4' => $company['CDE_4_correo_contacto'],
                    ],
                    'GTE' => [
                        'GTE_1' => '01',
                        'GTE_2' => 'IVA',
                    ]
                ],
                'ADQ' => [
                    'ADQ_1' => $customer['person'],
                    'ADQ_2' => $customer['document'],
                    'ADQ_3' => $customer['type_id'],
                    'ADQ_4' => $customer['regime'],
                    'ADQ_6' => $customer['business_name'].' '.$customer['business_surname'],
                    'ADQ_7' => $customer['tradename'],
                    'ADQ_8' => $customer['business_name'].' '.$customer['business_surname'],
                    'ADQ_9' => $customer['business_surname'],
                    'ADQ_10' => $customer['address'],
                    'ADQ_11' => $customer['departamen_code'],
                    'ADQ_13' => $customer['city'],
                    'ADQ_14' => $customer['postal_code'],
                    'ADQ_15' => 'CO',
                    'ADQ_19' => $customer['departament_name'],
                    'ADQ_21' => 'COLOMBIA',
                    'ADQ_22' => $customer['code_document'],
                    'ADQ_23' => $customer['municipal_code'],
                    'TCR' => [
                        'TCR_1' => $customer['tax_responsibilities'],
                    ],
                    'ILA' => [
                        'ILA_1' => $customer['business_name'].' '.$customer['business_surname'],
                        'ILA_2' => $customer['document'],
                        'ILA_3' => $customer['type_id'],
                        'ILA_4' => $customer['code_document'],
                    ],
                    'DFA' => [
                        'DFA_1' => 'CO',
                        'DFA_2' => $customer['departamen_code'],
                        'DFA_3' => $customer['postal_code'],
                        'DFA_4' => $customer['municipal_code'],
                        'DFA_5' => 'COLOMBIA',
                        'DFA_6' => $customer['departament_name'],
                        'DFA_7' => $customer['city'],
                        'DFA_8' => $customer['address'],
                    ],
                    'CDA' => [
                        'CDA_1' => '1',
                        'CDA_2' => $customer['person_charge'],
                        'CDA_3' => $customer['person_phone'],
                        'CDA_4' => $customer['mail'],
                    ],
                    'GTA' => [
                        'GTA_1' => '01',
                        'GTA_2' => 'IVA',
                    ]
                ],
                'DRF' => [
                    'DRF_1' => $company['DRF_1_numero_autorizacion_dian'],
                    'DRF_2' => $company['DRF_2_fecha_inicio'],
                    'DRF_3' => $company['DRF_3_fech_fin'],
                    'DRF_4' => $company['ICC_9_prefijo_facturacion_autorizado'],
                    'DRF_5' => $company['DRF_5_rango_minimo'],
                    'DRF_6' => $company['DRF_6_rango_maximo'],
                ],
                'MEP' => [
                    'MEP_1' => '10',
                    'MEP_2' => '1',
                    'MEP_3' => $due_date,
                ],
                'TOT' => [
                    'TOT_1' => round($sale['subtotal'],2),
                    'TOT_2' => 'COP',
                    'TOT_3' => round($sale['subtotal']-$sale['dto'],2),
                    'TOT_4' => 'COP',
                    'TOT_5' => round($sale['subtotal']-$sale['dto'],2),
                    'TOT_6' => 'COP',
                    'TOT_7' => round($sale['subtotal']-$sale['dto'],2),
                    'TOT_8' => 'COP',
                    'TOT_9' => round($sale['dto'],2),
                    'TOT_10' => 'COP'
                ],
                'TIM' => $impuestos
            ];
            $data = array_merge( $simple, $discount, $dinamic );

            xml_file( $data, $template['ftech_status'], $credit_note_id, 'NOTA' );

        }

    } */

}









/* function xml_file( $data, $type, $ids, $seg ){

    $objetoXML = new XMLWriter();

    switch ($type){
        case 0: $objetoXML->openURI($seg.".xml");break;
        case 1: $objetoXML->openMemory(); break;
    }

    $objetoXML->startDocument('1.0', 'UTF-8');
    $objetoXML->setIndent(true);
    $objetoXML->setIndentString("\t");
    $objetoXML->startElement($seg);
    $objetoXML->writeAttribute("xmlns:xsi", "http://www.w3.org/2001/XMLSchema-instance");
    $objetoXML->writeAttribute("xmlns:xsd", "http://www.w3.org/2001/XMLSchema");

    foreach ( $data as $a => $na ){
        foreach ( $na as $b => $nb ){
            $objetoXML->startElement($b);
            foreach ( $nb as $c => $nc ){

                if( is_array( $nc ) ){
                    $objetoXML->startElement(substr($c,0,3));
                    foreach ( $nc as $d => $nd ){

                        if( is_array( $nd ) ){
                            $objetoXML->startElement($d);
                            foreach ( $nd as $e => $ne ){
                                $objetoXML->startElement( $e);
                                $objetoXML->text($ne);
                                $objetoXML->endElement();
                            }
                            $objetoXML->endElement();
                        }else{
                            $objetoXML->startElement($d); $objetoXML->text($nd); $objetoXML->endElement();
                        }

                    }
                    $objetoXML->endElement();
                }else{
                    $objetoXML->startElement($c); $objetoXML->text($nc); $objetoXML->endElement();
                }

            }
            $objetoXML->endElement();
        }
    }

    $objetoXML->fullEndElement ();

    $objetoXML->endElement();
    $objetoXML->endDocument();

    switch ($type){
        case 1: interaction_nusopa( base64_encode( $objetoXML->outputMemory() ), $seg, $ids ); break;
        //case 1: echo base64_encode( $objetoXML->outputMemory() ); break;
    }
} */





/* function interaction_nusopa(string $base64, string $seg, int $ids): void {
    $wsdl = "https://ws.facturatech.co/v2/pro/index.php?wsdl";
    $username = "80425146";
    $password = "2085a62a6b7f2fca650782d5e3df052255a426e43cf177f4a141fa39399a0fd4";
    $userAgent = "Apponlinecol-fscdist/1.3";
    $context = stream_context_create([ 'http' => [ 'header' => "User-Agent: $userAgent\r\n" ] ]);

    try {
        $client = new SoapClient($wsdl, [ 'encoding' => 'UTF-8', 'trace' => true, 'exceptions' => true, 'cache_wsdl' => WSDL_CACHE_NONE, 'stream_context' => $context ]);
        $result = $client->__soapCall('FtechAction.uploadInvoiceFile', ["username"=>$username, "password"=>$password, "xmlBase64"=>$base64]);

        if (!isset($result->code)) { throw new Exception("Respuesta inválida del servicio SOAP"); }

        switch ($result->code) {
            case '201':
                if ($seg === 'FACTURA') {
                    $data = [ 'id'=>$ids, 'response_fe'=>json_encode($result), 'transaccionID'=>$result->transaccionID ] ;
                    ControllerGeneral::ctrUpdateRowDynamic( 'sale', $data ) ;
                    status_file( $ids, $seg ); cufe_soap( $ids );
                }
                elseif ($seg === 'NOTA') {
                    $data = [ 'id'=>$ids, 'cude'=>json_encode($result), 'transactionID_CN'=>$result->transaccionID ] ;
                    ControllerGeneral::ctrUpdateRowDynamic( 'sale', $data ) ;
                    status_file( $ids, $seg );
                }
                break;
            default:
                    $errorMsg = $result->error ?? 'Error desconocido'; error($errorMsg);
                    $field = $seg === 'FACTURA' ? 'response_fe' : 'cude';
                    ControllerGeneral::ctrUpdateFieldUnique('sale', $field, ['id' => $ids, 'set' => $errorMsg]);
                    break;
        }
    }
    catch (Exception $e) {
        $prefix = $e instanceof SoapFault ? 'SOAP Fault' : 'Error';
        ControllerGeneral::ctrUpdateFieldUnique('sale', 'response', [ 'id' => $ids, 'set' => "$prefix: " . $e->getMessage() ]);
    }
} */


/* function status_file(int $ids, string $seg): bool {
    $invoice = ControllerGeneral::ctrRecord('single', 'sale', 'where id=' . $ids);
    $suffix = $seg === 'FACTURA' ? 'fe' : 'cn';
    $reply = $seg === 'FACTURA' ? 'response_fe' : 'cude';

    $wsdl = "https://ws.facturatech.co/v2/pro/index.php?wsdl";
    $username = "80425146";
    $password = "2085a62a6b7f2fca650782d5e3df052255a426e43cf177f4a141fa39399a0fd4";
    $userAgent = "Apponlinecol-fscdist/1.3";
    $context = stream_context_create([ 'http' => [ 'header' => "User-Agent: $userAgent\r\n" ] ]);

    try {
        $client = new SoapClient($wsdl, [ 'encoding' => 'UTF-8', 'trace' => true, 'exceptions' => true, 'cache_wsdl' => WSDL_CACHE_NONE, 'stream_context' => $context ]);

        $transaccionID = $seg === 'FACTURA' ? $invoice['transaccionID'] : $invoice['transactionID_CN'] ;
        if (!$transaccionID) { throw new Exception("Transacción no encontrada para el tipo: $seg"); }

        $result = $client->__soapCall('FtechAction.documentStatusFile', [ "username"=>$username, "password"=>$password, "transaccionID"=>$transaccionID ]);

        $data = [ 'id'=>$ids, "status_$suffix"=>$result->code ?? 'SIN_CODIGO', "$reply"=>json_encode($result) ];
        ControllerGeneral::ctrUpdateRowDynamic( 'sale', $data ) ;

        return true;
    }
    catch (Throwable $e) {
        $error = $e->getMessage();
        $data = [ 'id'=>$ids, "status_$suffix"=>'failure to communicate for change of status', "$reply"=>$$error ?? 'Error desconocido' ];
        ControllerGeneral::ctrUpdateRowDynamic( 'sale', $data ) ;
        return false;
    }
}
function cufe_soap(int $ids): ?string {
    $invoice = ControllerGeneral::ctrRecord('single', 'sale', 'where id=' . $ids);
    $company = ControllerGeneral::ctrRecord('single', 'company', 'where id=1');

    $wsdl = "https://ws.facturatech.co/v2/pro/index.php?wsdl";
    $username = "80425146";
    $password = "2085a62a6b7f2fca650782d5e3df052255a426e43cf177f4a141fa39399a0fd4";
    $userAgent = "Apponlinecol-fscdist/1.3";
    $context = stream_context_create([ 'http' => [ 'header' => "User-Agent: $userAgent\r\n" ] ]);

    try {
        $client = new SoapClient($wsdl, [ 'encoding' => 'UTF-8', 'trace' => true, 'exceptions' => true, 'cache_wsdl' => WSDL_CACHE_NONE, 'stream_context' => $context ]);
        $result = $client->__soapCall('FtechAction.getCUFEFile', [ "username"=>$username, "password"=>$password, 'prefijo'=>$company['ICC_9_prefijo_facturacion_autorizado'], 'folio'=>$invoice['sales']] );

        if (isset($result->resourceData)) {
            ControllerGeneral::ctrUpdateFieldUnique('sale','cufe', [ 'id'=>$invoice['id'], 'set'=>$$result->resourceData ] );
            return $result->resourceData;
        }
        else { throw new Exception("CUFE no disponible o respuesta inválida."); }

    }
    catch (Throwable $e) {
        $error = $e->getMessage();
        ControllerGeneral::ctrUpdateFieldUnique('sale', 'cufe', [ 'id'=>$ids, 'set'=>$error ?? 'Error desconocido' ]);
        return false;
    }
} */