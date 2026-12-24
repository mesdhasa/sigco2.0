<?php

if(isset($_SESSION['droit']['a15']) and $_SESSION['droit']['a15']=="1"  ) {
}else{
	redirect('home');
}
require_once('tete.php');
$val = "";
if(isset($_SESSION['sesnumber'])){
	$val = $_SESSION['sesnumber'];
}

?>

<div class="page-header">

							<h1>

								<small>

									<i class="ace-icon fa fa-angle-double-right"></i>
									Rechercher un AWB

								</small>

							</h1>

						</div>

					<div class="page-content">
						<?php
						if($this->session->flashdata('sms2')){
						?>
						<div class="alert alert-danger alert-dismissible" role="alert">
						  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
						  <strong><?php echo $this->session->flashdata('sms2');?></strong>
						</div>
						<?php } ?>

						<?php // Filtres (Bloc 03) : comme Details de caisse (periode + transporteur), plus type et n° AWB.
						$f = (isset($filtre) && is_array($filtre)) ? $filtre : array();
						$f_val = function ($k) use ($f) { return isset($f[$k]) ? (string) $f[$k] : ''; };
						?>
						<div class="row">
							<div class="col-lg-12">
							<?php echo form_open('facture/recherche','data-sigco-recharge="'.base_url('facture').'" class="form-inline" style="margin-bottom:10px"');?>
								<div class="form-group">
									<label for="noawbl"><strong>AWB No.</strong></label>
									<input autocomplete="off" type="text" name="noawbl" id="noawbl" class="form-control input-sm" placeholder="Numero d'AWB" value="<?php echo e($f_val('awb')); ?>" style="width:150px" />
								</div>
								<div class="form-group">
									<label for="datecustum"><strong>Date du</strong></label>
									<input autocomplete="off" type="text" class="form-control input-sm" id="datecustum" placeholder="jj/mm/aaaa" name="date1" value="<?php echo e($f_val('date1')); ?>" style="width:110px" />
								</div>
								<div class="form-group">
									<label for="datecustum2"><strong>au</strong></label>
									<input autocomplete="off" type="text" class="form-control input-sm" id="datecustum2" placeholder="jj/mm/aaaa" name="date2" value="<?php echo e($f_val('date2')); ?>" style="width:110px" />
								</div>
								<div class="form-group">
									<select class="form-control input-sm" name="compagnie">
										<option value="">---- Tous les transporteurs ----</option>
										<?php foreach((isset($compagnie) ? $compagnie : array()) as $row){ ?>
										<option value="<?php echo (int) $row->idcompagnie?>"<?php echo ((string)(int)$row->idcompagnie === $f_val('compagnie')) ? ' selected' : ''; ?>><?php echo e(strtoupper($row->compagnie))?></option>
										<?php } ?>
									</select>
								</div>
								<div class="form-group">
									<select class="form-control input-sm" name="type">
										<option value="">---- Import et Export ----</option>
										<option value="import"<?php echo $f_val('type') === 'import' ? ' selected' : ''; ?>>Import</option>
										<option value="export"<?php echo $f_val('type') === 'export' ? ' selected' : ''; ?>>Export</option>
									</select>
								</div>
								<button class="btn btn-sm btn-primary" type="submit">
									<i class="ace-icon fa fa-search"></i>
									Recherche
								</button>
							<?php echo form_close();?>
							</div>
						</div>
						<div class="row">
							   <div class="col-lg-7">
								<div class="col-lg-6 col-lg-push-5">
                  <?php echo form_open('facture/add_awb_export','class="form-inline"');?>

                    <div class="input-group">
                      <input autocomplete="off" type="text" name="awblnum" id="awblnum" size="20%" class="form-control" placeholder="" value="" required />
                      <span class="input-group-btn">
                      <button class="btn btn-sm btn-primary" type="submit">
                                 <i class="ace-icon fa fa-plus"></i>
                            Ajouter
                              </button>

                      </span>
                    </div>

                      <?php echo form_close();?>

                                  </br>
                  </div>
						</div>
					</div>
						<div class="row">
							<div class="col-lg-12 col-md-12 col-xs-12">
								TAG
<!-- <span class="label label-default">Default</span> -->
<!-- <span class="label label-primary">Primary</span> -->
<!-- <span class="badge badge-secondary">Secondary</span> -->
<span class="badge badge-success">Export</span>
<span class="label label-danger">Deliver</span>
<!-- <span class="badge badge-warning">Warning</span> -->
<!-- <span class="badge badge-info">Info</span> -->
<span class="badge badge-light">Import</span>
<!-- <span class="badge badge-dark">Dark</span> -->
<?php if (is_array($data) && isset($data['sigco'])) { ?>
							<div class="sigco-pagination-barre"><?php echo $data['sigco']['selecteur'];?> <span class="text-muted"><?php echo (int) $data['sigco']['total'];?> r&eacute;sultat(s) &ndash; page <?php echo (int) $data['sigco']['page'];?> / <?php echo (int) $data['sigco']['pages'];?></span> <?php echo $data['sigco']['liens'];?></div>
<?php } ?>
							<div class="table-responsive">
<table id="simple-table" data-sigco-pagination="serveur" class="table  table-bordered table-hover table-condensed">
										<p></p>
											<thead>
												<tr>
													<th class="center"></th>
													<th class="center">AWB No.</th>
													<th class="center">Qty</th>
													<th class="center">Consignee</th>
													<th class="center">Transporteur</th>
													<th class="center">Package</th>
													<th class="center">Weight (KGS)</th>
													<th class="center">Freight</th>
													<th class="center">Weight charge</th>
													<th class="center">Currency</th>
													<th class="center">PP</th>
													<th class="center">CC</th>
													<th class="center">NC</th>
													<th class="center"></th>
												</tr>
											</thead>


											<tbody><?php  if  ( ! is_array($data) || $data['data'] == ""){ ?>
											<?php } else {?>
												<?php $g=0;foreach ($data['data'] as $row) {$g++;?>
													<?php if($row->datelivre=="" AND $row->typeawbl=="import") {?>
													<?php if( $row->shot=="1") {?>
														<tr >
															<td class="center"><?php 	echo $g;?></td>
															<td class="center"><?php 	echo $row->indice;?><?php 	echo $row->awbl;?></td>
															<td class="center"><?php 	echo $row->qty;?></td>
															<td class="left"><?php 		echo $row->consignee;?></td>
															<td class="left"><?php echo isset($row->compagnie) ? e($row->compagnie) : '';?></td>
															<td class="left"><?php 		echo $row->package;?></td>
															<td class="center"><?php 	echo $row->weight;?></td>
															<td class="center"><?php 	echo $row->freight;?></td>
															<td class="center"><?php 	echo $row->weight_charge;?></td>
															<td class="center"><?php 	echo $row->currency;?></td>
															<td class="center">
															<?php if($row->prepaid=="1"){?>
															<i class="fa fa-check" aria-hidden="true"></i>
															<?php }?>
															</td>
															<td class="center">
															<?php if($row->collect=="1"){?>
															<i class="fa fa-check" aria-hidden="true"></i>
															<?php }?>
															</td>
															<td class="center">
															<?php if($row->nocharge=="1"){?>
															<i class="fa fa-check" aria-hidden="true"></i>
															<?php }?>
															</td>
															<td class="center" style="width:5%">
																<!-- <?php if($row->typeawbl=="import"){?>
																	<a href="javascript:void(0)" class="btn btn-sm btn-primary" disabled>
																		 <i class="fa fa-credit-card" aria-hidden="true"></i>
																	Facturer
																	</a>
																<?php }?> -->
															</td>
														</tr>
													<?php }else{?>
														<tr >
															<td class="center"><?php 	echo $g;?></td>
															<td class="center"><?php 	echo $row->indice;?><?php 	echo $row->awbl;?></td>
															<td class="center"><?php 	echo $row->qty;?></td>
															<td class="left"><?php 		echo $row->consignee;?></td>
															<td class="left"><?php echo isset($row->compagnie) ? e($row->compagnie) : '';?></td>
															<td class="left"><?php 		echo $row->package;?></td>
															<td class="center"><?php 	echo $row->weight;?></td>
															<td class="center"><?php 	echo $row->freight;?></td>
															<td class="center"><?php 	echo $row->weight_charge;?></td>
															<td class="center"><?php 	echo $row->currency;?></td>
															<td class="center">
															<?php if($row->prepaid=="1"){?>
															<i class="fa fa-check" aria-hidden="true"></i>
															<?php }?>
															</td>
															<td class="center">
															<?php if($row->collect=="1"){?>
															<i class="fa fa-check" aria-hidden="true"></i>
															<?php }?>
															</td>
															<td class="center">
															<?php if($row->nocharge=="1"){?>
															<i class="fa fa-check" aria-hidden="true"></i>
															<?php }?>
															</td>
															<td class="center" style="width:5%">
																<?php if($row->typeawbl=="import"){?>
																	<a href="<?php echo base_url()?>facture/facturerbill/f/rech/<?php 	echo $row->awbl;?>/<?php 	echo $row->segmentid;?>" class="btn btn-sm btn-primary">
																		 <i class="fa fa-credit-card" aria-hidden="true"></i>
																	Facturer
																	</a>
																<?php }?>
															</td>
														</tr>
													<?php }  ?>
													<?php }  ?>
													<?php if($row->datelivre!="" AND $row->typeawbl=="import") {?>
													<?php if( $row->shot=="1") {?>
														<tr class="danger">
															<td class="center"><?php 	echo $g;?></td>
															<td class="center"><?php 	echo $row->indice;?><?php 	echo $row->awbl;?></td>
															<td class="center"><?php 	echo $row->qty;?></td>
															<td class="left"><?php 		echo $row->consignee;?></td>
															<td class="left"><?php echo isset($row->compagnie) ? e($row->compagnie) : '';?></td>
															<td class="left"><?php 		echo $row->package;?></td>
															<td class="center"><?php 	echo $row->weight;?></td>
															<td class="center"><?php 	echo $row->freight;?></td>
															<td class="center"><?php 	echo $row->weight_charge;?></td>
															<td class="center"><?php 	echo $row->currency;?></td>
															<td class="center">
															<?php if($row->prepaid=="1"){?>
															<i class="fa fa-check" aria-hidden="true"></i>
															<?php }?>
															</td>
															<td class="center">
															<?php if($row->collect=="1"){?>
															<i class="fa fa-check" aria-hidden="true"></i>
															<?php }?>
															</td>
															<td class="center">
															<?php if($row->nocharge=="1"){?>
															<i class="fa fa-check" aria-hidden="true"></i>
															<?php }?>
															</td>
															<td class="center" style="width:5%">
																<!-- <?php if($row->typeawbl=="import"){?>
																	<a href="javascript:void(0)" class="btn btn-sm btn-primary" disabled>
																		 <i class="fa fa-credit-card" aria-hidden="true"></i>
																	Facturer
																	</a>
																<?php }?> -->
															</td>
														</tr>
													<?php }else{?>
														<tr class="danger">
															<td class="center"><?php 	echo $g;?></td>
															<td class="center"><?php 	echo $row->indice;?><?php 	echo $row->awbl;?></td>
															<td class="center"><?php 	echo $row->qty;?></td>
															<td class="left"><?php 		echo $row->consignee;?></td>
															<td class="left"><?php echo isset($row->compagnie) ? e($row->compagnie) : '';?></td>
															<td class="left"><?php 		echo $row->package;?></td>
															<td class="center"><?php 	echo $row->weight;?></td>
															<td class="center"><?php 	echo $row->freight;?></td>
															<td class="center"><?php 	echo $row->weight_charge;?></td>
															<td class="center"><?php 	echo $row->currency;?></td>
															<td class="center">
															<?php if($row->prepaid=="1"){?>
															<i class="fa fa-check" aria-hidden="true"></i>
															<?php }?>
															</td>
															<td class="center">
															<?php if($row->collect=="1"){?>
															<i class="fa fa-check" aria-hidden="true"></i>
															<?php }?>
															</td>
															<td class="center">
															<?php if($row->nocharge=="1"){?>
															<i class="fa fa-check" aria-hidden="true"></i>
															<?php }?>
															</td>
															<td class="center" style="width:5%">
																<?php if($row->typeawbl=="import"){?>
																	<a href="<?php echo base_url()?>facture/facturerbill/f/rech/<?php 	echo $row->awbl;?>/<?php 	echo $row->segmentid;?>" class="btn btn-sm btn-primary">
																		 <i class="fa fa-credit-card" aria-hidden="true"></i>
																	Facturer
																	</a>
																<?php }?>
															</td>
														</tr>
													<?php }  ?>
													<?php }  ?>
													<!-- <?php if($row->datelivre!="" AND $row->typeawbl=="import") {?>
														<tr class="danger">
															<td class="center"><?php 	echo $g;?></td>
															<td class="center"><?php 	echo $row->indice;?><?php 	echo $row->awbl;?></td>
															<td class="center"><?php 	echo $row->qty;?></td>
															<td class="left"><?php 		echo $row->consignee;?></td>
															<td class="left"><?php echo isset($row->compagnie) ? e($row->compagnie) : '';?></td>
															<td class="left"><?php 		echo $row->package;?></td>
															<td class="center"><?php 	echo $row->weight;?></td>
															<td class="center"><?php 	echo $row->freight;?></td>
															<td class="center"><?php 	echo $row->weight_charge;?></td>
															<td class="center"><?php 	echo $row->currency;?></td>
															<td class="center">
															<?php if($row->prepaid=="1"){?>
															<i class="fa fa-check" aria-hidden="true"></i>
															<?php }?>
															</td>
															<td class="center">
															<?php if($row->collect=="1"){?>
															<i class="fa fa-check" aria-hidden="true"></i>
															<?php }?>
															</td>
															<td class="center">
															<?php if($row->nocharge=="1"){?>
															<i class="fa fa-check" aria-hidden="true"></i>
															<?php }?>
															</td>
															<td class="center" style="width:5%">
																<?php if($row->typeawbl=="import"){?>
																	<a href="<?php echo base_url()?>facture/facturerbill/f/rech/<?php 	echo $row->awbl;?>/<?php 	echo $row->segmentid;?>" class="btn btn-sm btn-primary">
																		 <i class="fa fa-credit-card" aria-hidden="true"></i>
																	Facturer
																	</a>
																	<?php }?>

															</td>
														</tr>
													<?php }  ?> -->
													<?php if($row->nolivraison=="OK-export" AND $row->typeawbl=="export") {?>
														<?php if($row->void=="1"){?>
															<tr class="success" style="text-decoration: line-through;">
																	<td class="center"><?php 	echo $g;?></td>
																	<td class="center"><?php 	echo $row->indice;?><?php 	echo $row->awbl;?></td>
																	<td class="center"><?php 	echo $row->qty;?></td>
																	<td class="left"><?php 		echo $row->consignee;?></td>
															<td class="left"><?php echo isset($row->compagnie) ? e($row->compagnie) : '';?></td>
																	<td class="left"><?php 		echo $row->package;?></td>
																	<td class="center"><?php 	echo $row->weight;?></td>
																	<td class="center"><?php 	echo $row->freight;?></td>
																	<td class="center"><?php 	echo $row->weight_charge;?></td>
																	<td class="center"><?php 	echo $row->currency;?></td>
																	<td class="center">
																	<?php if($row->prepaid=="1"){?>
																	<i class="fa fa-check" aria-hidden="true"></i>
																	<?php }?>
																	</td>
																	<td class="center">
																	<?php if($row->collect=="1"){?>
																	<i class="fa fa-check" aria-hidden="true"></i>
																	<?php }?>
																	</td>
																	<td class="center">
																	<?php if($row->nocharge=="1"){?>
																	<i class="fa fa-check" aria-hidden="true"></i>
																	<?php }?>
																	</td>
																	<td class="center" style="width:5%">
																		<?php if($row->typeawbl=="export"){?>
																			<a href="<?php echo base_url()?>facture/facturerbill_ex/f/rech/<?php 	echo $row->awbl;?>/<?php 	echo $row->segmentid;?>" class="btn btn-sm btn-primary">
																				 <i class="fa fa-credit-card" aria-hidden="true"></i>
																			Facturer
																			</a>
																			<?php }?>

																	</td>
																</tr>
														<?php }else{?>
															<tr class="success">
																<td class="center"><?php 	echo $g;?></td>
																<td class="center"><?php 	echo $row->indice;?><?php 	echo $row->awbl;?></td>
																<td class="center"><?php 	echo $row->qty;?></td>
																<td class="left"><?php 		echo $row->consignee;?></td>
															<td class="left"><?php echo isset($row->compagnie) ? e($row->compagnie) : '';?></td>
																<td class="left"><?php 		echo $row->package;?></td>
																<td class="center"><?php 	echo $row->weight;?></td>
																<td class="center"><?php 	echo $row->freight;?></td>
																<td class="center"><?php 	echo $row->weight_charge;?></td>
																<td class="center"><?php 	echo $row->currency;?></td>
																<td class="center">
																<?php if($row->prepaid=="1"){?>
																<i class="fa fa-check" aria-hidden="true"></i>
																<?php }?>
																</td>
																<td class="center">
																<?php if($row->collect=="1"){?>
																<i class="fa fa-check" aria-hidden="true"></i>
																<?php }?>
																</td>
																<td class="center">
																<?php if($row->nocharge=="1"){?>
																<i class="fa fa-check" aria-hidden="true"></i>
																<?php }?>
																</td>
																<td class="center" style="width:5%">
																	<?php if($row->typeawbl=="export"){?>
																		<a href="<?php echo base_url()?>facture/facturerbill_ex/f/rech/<?php 	echo $row->awbl;?>/<?php 	echo $row->segmentid;?>" class="btn btn-sm btn-primary">
																			 <i class="fa fa-credit-card" aria-hidden="true"></i>
																		Facturer
																		</a>
																		<?php }?>

																</td>
															</tr>
														<?php }?>

													<?php }  ?>
													<?php if($row->nolivraison=="OK-MESDHASA2" AND $row->typeawbl=="MESDHASA2") {?>
														<tr class="warning">
															<td class="center"><?php 	echo $g;?></td>
															<td class="center"><?php 	echo $row->indice;?><?php 	echo $row->awbl;?></td>
															<td class="center"><?php 	echo $row->qty;?></td>
															<td class="left"><?php 		echo $row->consignee;?></td>
															<td class="left"><?php echo isset($row->compagnie) ? e($row->compagnie) : '';?></td>
															<td class="left"><?php 		echo $row->package;?></td>
															<td class="center"><?php 	echo $row->weight;?></td>
															<td class="center"><?php 	echo $row->freight;?></td>
															<td class="center"><?php 	echo $row->weight_charge;?></td>
															<td class="center"><?php 	echo $row->currency;?></td>
															<td class="center">
															<?php if($row->prepaid=="1"){?>
															<i class="fa fa-check" aria-hidden="true"></i>
															<?php }?>
															</td>
															<td class="center">
															<?php if($row->collect=="1"){?>
															<i class="fa fa-check" aria-hidden="true"></i>
															<?php }?>
															</td>
															<td class="center">
															<?php if($row->nocharge=="1"){?>
															<i class="fa fa-check" aria-hidden="true"></i>
															<?php }?>
															</td>
															<td class="center" style="width:5%">
																<?php if($row->typeawbl=="MESDHASA2"){?>
																	<a href="<?php echo base_url()?>facture/facturerbill_mesdhasa/f/rech/<?php 	echo $row->awbl;?>/<?php 	echo $row->segmentid;?>" class="btn btn-sm btn-primary">
																		 <i class="fa fa-credit-card" aria-hidden="true"></i>
																	Facturer
																	</a>
																	<?php }?>

															</td>
														</tr>
													<?php }  ?>
												<?php } ?>

										<?php	}?>

											</tbody>
										</table>
								</div>
<?php if (is_array($data) && isset($data['sigco'])) { ?>
							<div class="sigco-pagination-barre"><?php echo $data['sigco']['liens'];?></div>
<?php } ?>
							</div>

						</div>


					</div><!-- /.page-content -->
<?php require_once('pied.php');?>

<script>
jQuery(function($){
   $("#noawbl").mask("999-99999999");
});
</script>
