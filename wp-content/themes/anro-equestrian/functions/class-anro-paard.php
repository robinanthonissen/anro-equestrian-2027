<?php
/**
 * AnroPaard — Timber Post-class voor het CPT cpt_paard.
 *
 * Bundelt de ACF-velden (acf-json/group_anro_paard.json) in kant-en-klare
 * stukjes voor de Twig-templates, zodat de templates zelf geen logica
 * nodig hebben:
 *
 *   {{ post.jaar }}  {{ post.stamboek }}  {{ post.geslacht }}  {{ post.rol }}
 *   {{ post.data_rows }}   rijen voor het gegevensblok in de hero
 *   {{ post.badges }}      [ {value, label}, ... ] voor filters/badges
 *   {{ post.card_image }}  {{ post.hero_image }}   Timber\Image of null
 *   {{ post.gallery_items }} [ {type, image, src, caption}, ... ]
 *   {{ post.pedigree }}    6 vakjes voor de afstamming
 *   {{ post.results }}     [ {year, event, outcome}, ... ]
 */

class AnroPaard extends Timber\Post {

	protected function field( $name ) {
		return $this->meta( $name );
	}

	public function jaar() {
		return $this->field( 'geboortejaar' );
	}

	public function stamboek() {
		return $this->field( 'stamboek' );
	}

	protected function choice( $name ) {
		$value = $this->field( $name );
		if ( is_array( $value ) ) {
			return array( 'value' => $value['value'] ?? '', 'label' => $value['label'] ?? '' );
		}
		return $value ? array( 'value' => $value, 'label' => ucfirst( str_replace( '-', ' ', $value ) ) ) : null;
	}

	public function geslacht() {
		return $this->choice( 'geslacht' );
	}

	public function rol() {
		return $this->choice( 'rol' );
	}

	/** Geslacht + rol, bv. [Merrie, Fokmerrie] — stuurt filterchips en badges. */
	public function badges() {
		return array_values( array_filter( array( $this->geslacht(), $this->rol() ) ) );
	}

	public function tag_values() {
		return implode( ',', array_map( function( $t ) { return $t['value']; }, $this->badges() ) );
	}

	/** "Zangersheide · Merrie" */
	public function subline() {
		$parts = array_filter( array( $this->stamboek(), $this->geslacht()['label'] ?? '' ) );
		return implode( ' · ', $parts );
	}

	public function voornaam() {
		return strtok( $this->title(), ' ' );
	}

	public function data_rows() {
		$rows = array(
			array( 'label' => 'Stamboek', 'value' => $this->stamboek() ),
			array( 'label' => 'Geslacht', 'value' => $this->geslacht()['label'] ?? '' ),
			array( 'label' => 'Kleur', 'value' => $this->field( 'kleur' ) ),
			array( 'label' => 'Stokmaat', 'value' => $this->field( 'stokmaat' ) ),
			array( 'label' => 'Vader', 'value' => $this->field( 'vader' ) ),
			array( 'label' => 'Moeder', 'value' => $this->field( 'moeder' ) ),
			array( 'label' => 'Fokker', 'value' => $this->field( 'fokker' ) ),
		);
		return array_values( array_filter( $rows, function( $row ) {
			return $row['value'] !== '' && $row['value'] !== null;
		} ) );
	}

	public function card_image() {
		return $this->thumbnail() ?: $this->hero_image_only();
	}

	protected function hero_image_only() {
		$id = $this->field( 'hero_afbeelding' );
		return $id ? Timber::get_image( $id ) : null;
	}

	public function hero_image() {
		return $this->hero_image_only() ?: $this->thumbnail();
	}

	public function gallery_items() {
		$ids   = $this->field( 'galerij' ) ?: array();
		$items = array();
		foreach ( $ids as $id ) {
			$id   = is_array( $id ) ? ( $id['ID'] ?? $id['id'] ?? 0 ) : (int) $id;
			$mime = get_post_mime_type( $id );
			if ( ! $mime ) {
				continue;
			}
			$caption = wp_get_attachment_caption( $id );
			if ( strpos( $mime, 'video/' ) === 0 ) {
				$items[] = array(
					'type'    => 'video',
					'src'     => wp_get_attachment_url( $id ),
					'poster'  => $this->card_image(),
					'caption' => $caption,
				);
			} else {
				$image   = Timber::get_image( $id );
				$items[] = array(
					'type'    => 'image',
					'image'   => $image,
					'src'     => $image ? $image->src( 'img-xlarge' ) : '',
					'caption' => $caption,
				);
			}
		}
		return $items;
	}

	public function over_titel() {
		return $this->field( 'over_titel' ) ?: 'Karakter & aanleg';
	}

	/**
	 * De 6 vakjes van de afstamming. 'accent' = gouden kaart (vader en vader
	 * van moeder, zoals in het oorspronkelijke ontwerp).
	 */
	public function pedigree() {
		$gp = function( $name ) {
			$g = $this->field( $name ) ?: array();
			$naam = trim( $g['naam'] ?? '' );
			$v = trim( $g['vader'] ?? '' );
			$m = trim( $g['moeder'] ?? '' );
			if ( $naam === '' && $v === '' && $m === '' ) {
				return null;
			}
			return array(
				'name' => $naam ?: 'n.n.',
				'sub'  => ( $v || $m ) ? 'v. ' . ( $v ?: 'n.n.' ) . ' · m. ' . ( $m ?: 'n.n.' ) : '',
			);
		};

		$boxes = array(
			array( 'class' => 'ped-sire', 'label' => 'Vader', 'parent' => true, 'accent' => true,
				'data' => $this->field( 'vader' ) ? array( 'name' => $this->field( 'vader' ), 'sub' => '' ) : null ),
			array( 'class' => 'ped-gp-sire-sire', 'label' => 'V. vader', 'data' => $gp( 'vader_vader' ) ),
			array( 'class' => 'ped-gp-sire-dam', 'label' => 'M. vader', 'data' => $gp( 'vader_moeder' ) ),
			array( 'class' => 'ped-dam', 'label' => 'Moeder', 'parent' => true,
				'data' => $this->field( 'moeder' ) ? array( 'name' => $this->field( 'moeder' ), 'sub' => '' ) : null ),
			array( 'class' => 'ped-gp-dam-sire', 'label' => 'V. moeder', 'accent' => true, 'data' => $gp( 'moeder_vader' ) ),
			array( 'class' => 'ped-gp-dam-dam', 'label' => 'M. moeder', 'data' => $gp( 'moeder_moeder' ) ),
		);

		$boxes = array_values( array_filter( $boxes, function( $b ) { return ! empty( $b['data'] ); } ) );
		return $boxes;
	}

	public function results() {
		$rows = $this->field( 'resultaten' ) ?: array();
		$out  = array();
		foreach ( $rows as $row ) {
			if ( empty( $row['wedstrijd'] ) && empty( $row['resultaat'] ) ) {
				continue;
			}
			$out[] = array(
				'year'    => $row['jaar'] ?? '',
				'event'   => $row['wedstrijd'] ?? '',
				'outcome' => $row['resultaat'] ?? '',
			);
		}
		return $out;
	}
}
