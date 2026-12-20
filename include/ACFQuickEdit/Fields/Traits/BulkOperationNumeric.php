<?php

namespace ACFQuickEdit\Fields\Traits;

trait BulkOperationNumeric {

	/**
	 *	@inheritdoc
	 */
	public function get_bulk_operations() {
		return [
			'add'      => __('+','acf-quickedit-fields'),
			'subtract' => __('&minus;','acf-quickedit-fields'),
			'multiply' => __('&times;','acf-quickedit-fields'),
			'divide'   => __('&divide;','acf-quickedit-fields'),
		];
	}

	/**
	 *	@inheritdoc
	 */
	public function do_bulk_operation( $operation, $new_value, $object_id ) {

		$old_value = is_numeric( $this->get_value( $object_id, false ) ) ? floatval( $this->get_value( $object_id, false ) ) : 0.0;
		$new_value = floatval( $new_value );

		if ( 'add' === $operation ) {
			$value = $old_value + $new_value;
		} else if ( 'subtract' === $operation ) {
			$value = $old_value - $new_value;
		} else if ( 'multiply' === $operation ) {
			$value = $old_value * $new_value;
		} else if ( 'divide' === $operation ) {
			if ( $new_value != 0.0 ) {
				// Division by zero
				$value = $old_value / $new_value;
			} else {
				$value = $old_value;
			}
		} else {
			$value = $new_value;
		}

		return $this->sanitize_value( $value );
	}

	/**
	 *	@inheritdoc
	 */
	public function sanitize_value( $value, $context = 'db' ) {
		$value = is_numeric( $value ) ? floatval( $value ) : 0.0;
		// check min/max/step
		if ( isset( $this->acf_field['min'] ) && is_numeric( $this->acf_field['min'] ) ) {
			$value = max( floatval( $this->acf_field['min'] ), $value );
		}
		if ( isset( $this->acf_field['max'] ) && is_numeric( $this->acf_field['max'] ) ) {
			$value = min( floatval( $this->acf_field['max'] ), $value );
		}
		if ( isset( $this->acf_field['step'] ) && is_numeric( $this->acf_field['step'] ) && floatval( $this->acf_field['step'] ) != 0.0 ) {
			$step = floatval( $this->acf_field['step'] );
			$value = round( $value / $step ) * $step;
		}
		return $value;
	}

	/**
	 *	@inheritdoc
	 */
	public function validate_bulk_operation_value( $valid, $new_value, $operation ) {
		if ( 'add' === $operation ) {
		} else if ( 'subtract' === $operation ) {
		} else if ( 'multiply' === $operation ) {
		} else if ( 'divide' === $operation ) {
			// everybody loves division by zero
			return floatval( $new_value ) != 0.0;
		}
		return $valid;
	}
}
