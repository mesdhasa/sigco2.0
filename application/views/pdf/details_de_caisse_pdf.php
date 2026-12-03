<?php
// Compatibilite PHP 8 (Bloc 02) : initialisations implicites en PHP 7, obligatoires en PHP 8
isset($sum_tab) OR $sum_tab = array();
isset($sum_tab['id']) OR $sum_tab['id'] = array();
?><?php
$content = "
<style>
table {
border-collapse: collapse;
font-size:12px;
}

table {
border: 1px solid black;
padding:3px;
}
 th, td {
border: 1px solid black;
padding:3px;
}
.color{
background-color:#F5F5F5;
}
.color2{
background-color:#B0C4DE;
}
.color3{
  background-color:#d1d468;
  }
  .color4{
    background-color:#cdedb5;
    }
    .color5{
      background-color:#f7e5e5;
      }
.span1{
font-size: 25px;
font-weight: bold;
font-style: italic;
}
/* Recapitulatif par compagnie : 11 colonnes, largeurs fixes pour tenir dans la page */
.width9{ width: 22mm; }
.width90{ width: 22mm; }
.width10{ width: 50px; }
.span2{
font-size: 15px;
font-weight: bold;
font-style: italic;
text-align: center;
}
.p3{
font-size: 15px;
font-weight: bold;
font-style: italic;
}
.size_txt{
font-size: 15px;

}
.b{font-weight: bold;}
.recap{font-size:10px;}
.recap .size_txt{font-size:12px;}
</style>
<page backtop=\"5mm\" backbottom=\"5mm\" backleft=\"10mm\" backright=\"2mm\" footer=\"page\">
<span class='span1'>MESDHASA</span><br/>
<span class='span2'>Details caisse </span><br/>
<span class='span2'>".sigco_libelle_transporteur(isset($compagnie) ? $compagnie : array(), $this->uri->segment(5))."</span><br/>
<span  class='span2'><p>".dateVersChainetext($this->uri->segment(3))." au ".dateVersChainetext($this->uri->segment(4))."<br/><br/> </p></span>
<table>
<thead>
<tr>
<th  align='center'></th>
<th align='center'>Waybill</th>
<th align='center'>Date of Arrival /<br> Date of Departure</th>
<th align='center'>Flight No</th>
<th align='center'>Compagnie</th>
<th align='center'>Encaisse</th>
<th align='center'>Currency</th>
<th align='center'>Description</th>
</tr>
</thead>
<tbody>";
$sum_tab['id']=array();
$sum_tab['air_fees_usd']=array();
$sum_tab['air_fees_htg']=array();
$sum_tab['info_fees_usd']=array();
$sum_tab['info_fees_htg']=array();
$sum_tab['freight_usd']=array();
$sum_tab['freight_htg']=array();
$sum_tab['storage_fees_usd']=array();
$sum_tab['storage_fees_htg']=array();
$sum_tab['due_agent_fees_usd']=array();
$sum_tab['due_agent_fees_htg']=array();
$sum_tab['freight2_usd']=array();
$sum_tab['freight2_htg']=array();
$a=0;
	$i = 0;
  $color = ""; foreach($lessegments as $rs){$i++;
if (!in_array($rs->idcompagnie,$sum_tab['id'])) {
  $sum_tab['compagnie'][$rs->idcompagnie]= $rs->compagnie;
  $sum_tab['id'][]= $rs->idcompagnie;
}
if (trim($rs->description)=='Airport Fees' and $rs->monnaie=='USD') {
$sum_tab['air_fees_usd'][$rs->idcompagnie][]= floatval($rs->montant_hc);
}
if (trim($rs->description)=='Airport Fees' and $rs->monnaie=='HTG') {
$sum_tab['air_fees_htg'][$rs->idcompagnie][]=$rs->montant_hc;
}
if (trim($rs->description)=='Redevance informatiques' and $rs->monnaie=='USD') {
$sum_tab['info_fees_usd'][$rs->idcompagnie][]=$rs->montant_hc;
}
if (trim($rs->description)=='Redevance informatiques' and $rs->monnaie=='HTG') {
$sum_tab['info_fees_htg'][$rs->idcompagnie][]=$rs->montant_hc;
}
if (trim($rs->description)=='Freight' and $rs->monnaie=='USD') {
$sum_tab['freight_usd'][$rs->idcompagnie][]=$rs->montant_hc;
}
if (trim($rs->description)=='Freight' and $rs->monnaie=='HTG') {
$sum_tab['freight_htg'][$rs->idcompagnie][]=$rs->montant_hc;
}
if ($rs->description=='Storage Fees ' and $rs->monnaie=='USD') {
$sum_tab['storage_fees_usd'][$rs->idcompagnie][]=$rs->montant_hc;
}
if ($rs->description=='Storage Fees' and $rs->monnaie=='HTG') {
$sum_tab['storage_fees_htg'][$rs->idcompagnie][]=$rs->montant_hc;
}
    if ($rs->monnaie == "USD"){
      $content .= "<tr  class='color4'  >
      <td  align='center'>".$i."</td>
      <td align='center'>".$rs->awb."</td>
      <td align='center'>". dateVersChainetext($rs->Date_of_arrival)."</td>
      <td align='center'>".$rs->Voyage_number."</td>
      <td align='center'>".$rs->compagnie."</td>
      <td align='center'>".$rs->montant_hc."</td>
      <td align='center'>".$rs->monnaie."</td>
      <td align='center'>".$rs->description."</td>
      </tr>";
    }else{
      $content .= "<tr  class='color5' >
      <td  align='center'>".$i."</td>
      <td align='center'>".$rs->awb."</td>
      <td align='center'>". dateVersChainetext($rs->Date_of_arrival)."</td>
      <td align='center'>".$rs->Voyage_number."</td>
      <td align='center'>".$rs->compagnie."</td>
      <td align='center'>".$rs->montant_hc."</td>
      <td align='center'>".$rs->monnaie."</td>
      <td align='center'>".$rs->description."</td>
      </tr>";
    }

}

$color = ""; foreach($lessegments2 as $rs){$i++;
  if (!in_array(($rs->idcompagnie ?? NULL),$sum_tab['id'])) {
    $sum_tab['compagnie'][($rs->idcompagnie ?? NULL)]= $rs->compagnie;
    $sum_tab['id'][]= ($rs->idcompagnie ?? NULL);
  }
  
  if (trim($rs->description)=='Other charges due agent' and $rs->monnaie=='USD') {
  $sum_tab['due_agent_fees_usd'][($rs->idcompagnie ?? NULL)][]=$rs->montant_hc;
  }
  if (trim($rs->description)=='Other charges due agent' and $rs->monnaie=='HTG') {
  $sum_tab['due_agent_fees_htg'][($rs->idcompagnie ?? NULL)][]=$rs->montant_hc;
  }
  if ((trim($rs->description)=='Weight charge' or trim($rs->description)=='Other charges due carrier') and $rs->monnaie=='USD') {
    $sum_tab['freight2_usd'][($rs->idcompagnie ?? NULL)][]=$rs->montant_hc;
    }
    if ((trim($rs->description)=='Weight charge' or trim($rs->description)=='Other charges due carrier') and $rs->monnaie=='HTG') {
      $sum_tab['freight2_htg'][($rs->idcompagnie ?? NULL)][]=$rs->montant_hc;
      }
      if ($rs->monnaie == "USD"){
        $content .= "<tr  class='color4'  >
        <td  align='center'>".$i."</td>
        <td align='center'>".$rs->awb."</td>
        <td align='center'>". dateVersChainetext($rs->Date_of_arrival)."</td>
        <td align='center'>".$rs->Voyage_number."</td>
        <td align='center'>".$rs->compagnie."</td>
        <td align='center'>".$rs->montant_hc."</td>
        <td align='center'>".$rs->monnaie."</td>
        <td align='center'>".$rs->description."</td>
        </tr>";
      }else{
        $content .= "<tr  class='color5' >
        <td  align='center'>".$i."</td>
        <td align='center'>".$rs->awb."</td>
        <td align='center'>". dateVersChainetext($rs->Date_of_arrival)."</td>
        <td align='center'>".$rs->Voyage_number."</td>
        <td align='center'>".$rs->compagnie."</td>
        <td align='center'>".$rs->montant_hc."</td>
        <td align='center'>".$rs->monnaie."</td>
        <td align='center'>".$rs->description."</td>
        </tr>";
      }
  
  }
  
$content .= "</tbody>
</table>
<br/><br/><br/>
<table class='recap'>
<thead>
<tr>
<th class='color2' align='center'>Compagnie</th>
<th class='width90 color4' align='center'>Import Fees<br>(USD)</th>
<th class='width90 color5' align='center'>Import Fees<br>(HTG)</th>
<th class='width9 color4' align='center'>Informatics fees<br>(USD)</th>
<th class='width9 color5' align='center'>Informatics fees<br>(HTG)</th>
<th class='width9 color4' align='center'>Total Freight paid<br>(USD)</th>
<th class='width9 color5' align='center'>Total Freight paid<br>(HTG)</th>
<th class='width9 color4' align='center'>Total Storage fees<br>(USD)</th>
<th class='width9 color5' align='center'>Total Storage fees<br>(HTG)</th>
<th class='width9 color4' align='center'>Due Agent fees<br>(USD)</th>
<th class='width9 color5' align='center'>Due Agent fees<br>(HTG)</th>
</tr>
</thead>
<tbody>";
$sum_total_air_fees_usd=0;
$sum_total_air_fees_htg=0;
$sum_total_info_fees_usd=0;
$sum_total_info_fees_htg=0;
$sum_total_freight_usd=0;
$sum_total_freight_htg=0;
$sum_total_storage_fees_usd=0;
$sum_total_storage_fees_htg=0;
$sum_total_due_agent_fees_usd=0;
$sum_total_due_agent_fees_htg=0;

for ($a = 0; $a < sigco_count($sum_tab['id']); $a++) {

$sum_total_air_fees_usd+=sigco_array_sum($sum_tab['air_fees_usd'][$sum_tab['id'][$a]] ?? NULL);
$sum_total_air_fees_htg+=sigco_array_sum($sum_tab['air_fees_htg'][$sum_tab['id'][$a]] ?? NULL);
$sum_total_info_fees_usd+=sigco_array_sum($sum_tab['info_fees_usd'][$sum_tab['id'][$a]] ?? NULL);
$sum_total_info_fees_htg+=sigco_array_sum($sum_tab['info_fees_htg'][$sum_tab['id'][$a]] ?? NULL);
$sumfreight_usd=(sigco_array_sum($sum_tab['freight_usd'][$sum_tab['id'][$a]] ?? NULL))+(sigco_array_sum($sum_tab['freight2_usd'][$sum_tab['id'][$a]] ?? NULL));
$sumfreight_htg=(sigco_array_sum($sum_tab['freight_htg'][$sum_tab['id'][$a]] ?? NULL))+(sigco_array_sum($sum_tab['freight2_htg'][$sum_tab['id'][$a]] ?? NULL));

$sum_total_freight_usd+=$sumfreight_usd;
$sum_total_freight_htg+=$sumfreight_htg;
$sum_total_storage_fees_usd+=sigco_array_sum($sum_tab['storage_fees_usd'][$sum_tab['id'][$a]] ?? NULL);
$sum_total_storage_fees_htg+=sigco_array_sum($sum_tab['storage_fees_htg'][$sum_tab['id'][$a]] ?? NULL);
$sum_total_due_agent_fees_usd+=sigco_array_sum($sum_tab['due_agent_fees_usd'][$sum_tab['id'][$a]] ?? NULL);
$sum_total_due_agent_fees_htg+=sigco_array_sum($sum_tab['due_agent_fees_htg'][$sum_tab['id'][$a]] ?? NULL);
$content .= "<tr  class=\"color\" >
<td  class='color2'  align='center'>".$sum_tab['compagnie'][$sum_tab['id'][$a]]."</td>
<td  class='color4' align='center'>".sigco_array_sum($sum_tab['air_fees_usd'][$sum_tab['id'][$a]] ?? NULL)."</td>
<td  class='color5' align='center'>".sigco_array_sum($sum_tab['air_fees_htg'][$sum_tab['id'][$a]] ?? NULL)."</td>
<td  class='color4' align='center'>".sigco_array_sum($sum_tab['info_fees_usd'][$sum_tab['id'][$a]] ?? NULL)."</td>
<td  class='color5'  align='center'>".sigco_array_sum($sum_tab['info_fees_htg'][$sum_tab['id'][$a]] ?? NULL)."</td>
<td  class='color4' align='center'>".$sumfreight_usd."</td>
<td  class='color5'  align='center'>".$sumfreight_htg."</td>
<td  class='color4' align='center'>".sigco_array_sum($sum_tab['storage_fees_usd'][$sum_tab['id'][$a]] ?? NULL)."</td>
<td  class='color5'  align='center'>".sigco_array_sum($sum_tab['storage_fees_htg'][$sum_tab['id'][$a]] ?? NULL)."</td>
<td  class='color4' align='center'>".sigco_array_sum($sum_tab['due_agent_fees_usd'][$sum_tab['id'][$a]] ?? NULL)."</td>
<td  class='color5'  align='center'>".sigco_array_sum($sum_tab['due_agent_fees_htg'][$sum_tab['id'][$a]] ?? NULL)."</td>
</tr>";
}
$content .= "<tr  class=\"color\" >
<td  class='color b size_txt'  align='center'>Total</td>
<td  class='color4' align='center'>".$sum_total_air_fees_usd."</td>
<td  class='color5'  align='center'>".$sum_total_air_fees_htg."</td>
<td  class='color4' align='center'>".$sum_total_info_fees_usd."</td>
<td  class='color5'  align='center'>".$sum_total_info_fees_htg."</td>
<td  class='color4' align='center'>".$sum_total_freight_usd."</td>
<td  class='color5'  align='center'>".$sum_total_freight_htg."</td>
<td  class='color4' align='center'>".$sum_total_storage_fees_usd."</td>
<td  class='color5'  align='center'>".$sum_total_storage_fees_htg."</td>
<td  class='color4' align='center'>".$sum_total_due_agent_fees_usd."</td>
<td  class='color5'  align='center'>".$sum_total_due_agent_fees_htg."</td>
</tr>";
$content .= "</tbody>
</table>
<br/><br/><br/>
<table>
<thead>
<tr class='color3'>
<th align='center'>Compagnie</th>
<th class='width90' align='center'>Total (USD)</th>
<th class='width90' align='center'>Total (HTG)</th>
</tr>
</thead>
<tbody>";

$sum_total_usd=$sum_total_air_fees_usd+$sum_total_info_fees_usd+$sum_total_freight_usd+$sum_total_storage_fees_usd+$sum_total_due_agent_fees_usd;
$sum_total_htg=$sum_total_air_fees_htg+$sum_total_info_fees_htg+$sum_total_freight_htg+$sum_total_storage_fees_htg+$sum_total_due_agent_fees_htg;



for ($a = 0; $a < sigco_count($sum_tab['id']); $a++) {
$sum_usd=(sigco_array_sum($sum_tab['air_fees_usd'][$sum_tab['id'][$a]] ?? NULL))+(sigco_array_sum($sum_tab['info_fees_usd'][$sum_tab['id'][$a]] ?? NULL))+(sigco_array_sum($sum_tab['freight_usd'][$sum_tab['id'][$a]] ?? NULL))+(sigco_array_sum($sum_tab['freight2_usd'][$sum_tab['id'][$a]] ?? NULL))+(sigco_array_sum($sum_tab['storage_fees_usd'][$sum_tab['id'][$a]] ?? NULL))+(sigco_array_sum($sum_tab['due_agent_fees_usd'][$sum_tab['id'][$a]] ?? NULL));
$sumf_htg=(sigco_array_sum($sum_tab['air_fees_htg'][$sum_tab['id'][$a]] ?? NULL))+(sigco_array_sum($sum_tab['info_fees_htg'][$sum_tab['id'][$a]] ?? NULL))+(sigco_array_sum($sum_tab['freight_htg'][$sum_tab['id'][$a]] ?? NULL))+(sigco_array_sum($sum_tab['freight2_htg'][$sum_tab['id'][$a]] ?? NULL))+(sigco_array_sum($sum_tab['storage_fees_htg'][$sum_tab['id'][$a]] ?? NULL))+(sigco_array_sum($sum_tab['due_agent_fees_htg'][$sum_tab['id'][$a]] ?? NULL));

$content .= "<tr  class=\"color\" >
<td   align='center'>".$sum_tab['compagnie'][$sum_tab['id'][$a]]."</td>
<td class='color4'  align='center'>".$sum_usd."</td>
<td  class='color5'  align='center'>".$sumf_htg."</td>
</tr>";
}
$content .= "<tr  class=\"color\" >
<td  class='color b size_txt'  align='center'>Total</td>
<td  class='color4' align='center'>".$sum_total_usd."</td>
<td  class='color5' align='center'>".$sum_total_htg."</td>
</tr>";
$content .= "</tbody>
</table>
</page>";
$html2pdf = new HTML2PDF('L','Legal','fr', false, 'ISO-8859-15');
$html2pdf->WriteHTML($content);
$html2pdf->Output();
?>
