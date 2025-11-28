<?php
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

$idr=$routes[3];
switch ( $routes[2] ){
    case 1: $tbl='sales'; $name=''; $prefix=$company['prefix']; $num='sale';    break;
    case 2: $tbl='changes_returns'; $name='Cambio y/o devolución'; $prefix='CD'; $num='id'; break;
}
$data = ControllerGeneral::ctrRecord('single', $tbl, ['id'=>$routes[3]] );

switch( $routes[2] ){
    case 1: $total_txt=$data['total']; break;
    case 2: $total_txt=$data['difference']; break;
}

$tPay = $data['cash'] + $data['card'] + $data['nequi'] + $data['daviplata'] + $data['bancolombia'] ;
$customer = ControllerGeneral::ctrRecord('single','customers', ['id'=>$data['client_id']] );
?>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap');
    body { font-family: 'Roboto', sans-serif; }
    li { list-style-type: none; }
    #print{ background-color: #ffffff; width: 340px; padding: 5px; font-weight: bold; font-size: 14px; }
    pre { font-family: 'Roboto', sans-serif; font-size: 14px; text-align: center; }
    .print-logo{ max-width: 50%; height: auto;}
</style>
<section>
    <div style="padding-bottom:700px"></div>
    <div id="print" >
        <div id="blqHeader">
            <div class="text-center pb-3"> <img src="<?=$url.str_replace('../','',$template['logo'])?>" class="print-logo" alt="logo"> </div>
            <pre class="header-print"><?=$template['print_header']?></pre>
        </div>
        <div id="blqBasicData" class="pt-3">
            <div class="text-end pb-2"><?=$name?> <?=$prefix.'-'.$data[$num]?></div>
            <div class="text-left">Fecha: <?=$data['created']?></div>
            <div class="text-left">Vendedor: <?=$data['vendor_name']?></div> <hr>
            <div>Cliente: <?=str_replace('.','',str_replace(',','',$customer['client_name']))?></div>
            <div>Correo: <?=$customer['email']?></div>
            <div>Cel: <?=$customer['phone']?></div>
        </div> <hr>
        <div id="blqTbl">

            <?php if( $routes[2] == 2 ): $products_in = json_decode($data['products_in'] ?? '[]', true); ?>
            <p class="text-center">Devolución</p>
            <table class="tbl table-sm w-100">
                <thead class="text-center"><th>Producto</th><th>Talla</th><th>Valor</th><th>Cant</th><th>Total</th></thead>
                <tbody>
                    <?php foreach( $products_in as $key => $value ): $tot = $value['pri'] * $value['qty']; ?>
                    <tr class="text-center">
                        <td class="text-start"><?=$value['pro']?></td>
                        <td class="text-start"><?=$value['siz']?></td>
                        <td><?=number_format( $value['pri'] )?></td>
                        <td><?=$value['qty']?></td>
                        <td class="text-end"><?=number_format( $tot )?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table><hr>
            <?php $products_out = json_decode($data['products_out'] ?? '[]', true); ?>
            <p class="text-center">Cambio</p>
            <table class="tbl table-sm w-100">
                <thead class="text-center"><th>Producto</th><th>Valor</th><th>Cant</th><th>Total</th></thead>
                <tbody>
                    <?php foreach( $products_out as $key => $value ): $tot = $value['pri'] * $value['qty']; ?>
                    <tr class="text-center">
                        <td class="text-start"><?=$value['pro']?></td>
                        <td><?=number_format( $value['pri'] )?></td>
                        <td><?=$value['qty']?></td>
                        <td class="text-end"><?=number_format( $tot )?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table><hr>
            <div class="row pb-3">
                <div class="col-9 text-end ">
                    <li>Entra:</li><li>Sale:</li><li><li>Excedente:</li>
                </div>
                <div class="col-3 text-end ">
                    <li><?=number_format($data['value_in'])?></li>
                    <li><?=number_format($data['value_out'])?></li>
                    <li><?=number_format($data['difference'])?></li>
                </div>
            </div>
            <?php endif?>

            <?php if( $routes[2] == 1 ): $products = json_decode($data['products'] ?? '[]', true); ?>
            <table class="tbl table-sm w-100">
                <thead class="text-center"><th>Producto</th><th>Talla</th><th>Valor</th><th>Cant</th><th>Total</th></thead>
                <tbody>
                    <?php foreach( $products as $key => $value ): $tot = $value['pri'] * $value['qty']; ?>
                    <tr class="text-center">
                        <td class="text-start"><?=$value['pro']?></td>
                        <td class="text-start"><?=$value['siz']?></td>
                        <td><?=number_format( $value['pri'] )?></td>
                        <td><?=$value['qty']?></td>
                        <td class="text-end"><?=number_format( $tot )?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table><hr>
            <div class="row pb-3">
                <div class="col-8 text-end ">
                    <li>Sub-total:</li><li>Dto:</li><li><li>Total:</li>
                </div>
                <div class="col-4 text-end ">
                    <li><?=number_format($data['sub_total'])?></li>
                    <li><?=number_format($data['discount'])?></li>
                    <li><?=number_format($data['total'])?></li>
                </div>
            </div>
            <?php endif?>
        </div>
        <div id="blqTxtValue" class="text-center text-sm">( Son: <?=valuesInLetters( abs($total_txt) )?> )<hr></div>
        <div id="blqQR"> <?php if( $routes[2] == 1  ) {
            /* $data_fe = json_decode( $data['data_fe'], true ); */
            $qrData = json_encode([
                'numfac' => $data['sale'] ,
                'FecFac' => date("Y-m-d", strtotime($data['created'])) ,
                'HorFac' => date("H:i:s", strtotime($data['created'])) ,
                'NitFac' => 900535202,
                'DocAdq' => $data['document'] ,
                'ValFac' => $data['sub_total'] ,
                'ValIva' => 0.00 ,
                'ValOtroIm' => 0.00,
                'ValTolFac' => $data['total'] ,
                'CUFE' => 'das87686fgdfgjkb5234234bnmbmn1123321'
            ]);
            $writer = new PngWriter();
            $qrCode = new QrCode( $qrData );
            $result = $writer->write($qrCode);
            $base64 = base64_encode($result->getString());
            $qrImage = "data:image/png;base64,".$base64;
            /* $cufe = wordwrap($data_fe['stamp']['cufe'], 45, "<br />",2); */ echo '
            <div class="text-center"><img src="'.$qrImage.'" alt="qrFE" /></div>
            <hr>'; }?>
        </div>
        <div id="blqLegal"><?php if( $routes[2] == 1 ){echo'
            <div class="text-center text-sm">
            Autorización de numeración de facturación N° '.$company['resolution'].' de '.$company['d_initial'].' con vigencia hasta '.$company['d_end'].'<br>
            Modalidad Factura Electrónica de venta<br>
            Prefijo '.$company['prefix'].' Desde N° '.$company['n_initial'].' hasta '.$company['n_end'].'<br>
            Responsable de Iva<br>
            Actividad económica: 1081<br>
            Tarifa ICA N° 4,14/1000<br><br>
                <div class="text-xs">
                    Esta factura se asimila en todos sus efectos a una letra de cambio de
                    conformidad con el Art. 774 del código de comercio. Autorizo que en
                    caso de incumplimiento de esta obligación sea reportado a las
                    centrales de riesgo, se cobraran intereses por mora.
                </div>
            </div> <hr> ';}?>
        </div>

        <div id="blqFooter">
            <pre class="footer-print"><?=$template['print_footer']?></pre>
            <div class="text-center text-sm pb-1">*Elaborado por www.apponlinecol.com*</div>
        </div>
    </div>
</section>

<script> let doc='<?=$data[$num]?>', prefix='<?=$prefix?>', role='<?=$user['role']?>', time=1000 ; </script>