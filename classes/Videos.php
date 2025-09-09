<?php
class Videos extends ElggObject {
	protected function initializeAttributes() {
		  parent::initializeAttributes();
		  $this->attributes['subtype'] = "videos";
	}
}