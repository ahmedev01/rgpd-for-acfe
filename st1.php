$role= get_post_meta( $post->ID, 'role', true );
                $rolenicename = 'Responsable des traitements';
                if ($role='chef') { $rolenicename = 'Chef de l\'établissement';}
    ?>
<div class="row">
		<div class="col-md-6">
			<h4>Siret:</h4>
			<p><?php echo $post->post_title; ?></p>
			<h3>Dirigeant/Responsable:</h3>
			<p><?php echo  get_post_meta( $post->ID, 'dirigeant', true ); ?></p>
			<h3>Adresse:</h3>
			<p><?php echo get_post_meta( $post->ID, 'adresse', true ); ?></p>
		</div>
		<div class="col-md-6">
			<h3>Nom de l'unité légale:</h3>
			<p><?php echo get_post_meta( $post->ID, 'uniteLegale', true ); ?></p>
			<h3>Rôle:</h3>
			<p><?php echo  $rolenicename; ?></p>
			<h3>Code Postal:</h3>
			<p><?php echo  get_post_meta( $post->ID, 'codePostal', true ); ?></p>
		</div>
	</div>
    
    <?php if(get_post_status( $post->ID )=='publish'){?>
        <div class="row">
		<div class="col-md-12">
			<h3 class="text-center text-success">
				L'unité légale avec le Siret <?php echo $post->post_title;?> est conforme RGPD.</h3>
		</div>
	</div>
<?php
    } 
    if (get_post_status( $post->ID )=='draft'){ ?>
        <div class="row">
		<div class="col-md-12">
			<h3 class="text-center text-warning">
				L'unité légale avec le Siret <?php echo $post->post_title; ?> est en attente de validation.
			</h3>
			<p class="text-center">
				Vous êtes le dirigeant, le responsable ou le DPO? Envoyez l'attestation signée maintenant!
			</p> <a href="<?php $soumtarget=get_option('submit_ettestation'); echo $soumtarget[0];?>" class="btn btn-primary btn-lg btn-block" type="button">Envoyer l'attestation pour validation</a>
		</div>
	</div><?php
                                              }?>
    </div>
           <?php 