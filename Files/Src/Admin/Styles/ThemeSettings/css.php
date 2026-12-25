<?php

if (function_exists('zonelyIncludeOverrideForRoute') 
    && zonelyIncludeOverrideForRoute(basename(__FILE__))) {
    return;
}
?>
<style>
	button.bukkitserver.nav-link.active {
		text-align: center;
		font-weight: bolder;
		color: #8591d8 !important;
		text-decoration: none;
		background-color: var(--variant-bg) !important;
		padding: 10px;
	}

	#zonely_aside_toggle {
		z-index: 1;
	}

	.header .zonelynav {
		font-size: 16px;
		color: var(--bs-black);
		    font-weight: 500 !important;
	}

	.navbar-zonelyshadow {
		top: 20px;
		box-shadow: inset 0 -3px var(--bs-black);
	}

	button.bukkitserver {
		color: var(--bs-black) !important;
		background-color: var(--variant-bg) !important;
	}

	.support-menu .card-header {
		background: linear-gradient(90deg, var(--variant-bg) 0%, var(--bs-info) 100%);
		border: 0px;
		box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
	}

	.dark-theme.fr-box.fr-basic .fr-wrapper {
		background-color: var(--variant-bg) !important;
	}

	.dark-theme.fr-box.fr-basic .fr-element {
		color: var(--bs-white) !important;
	}


	.page-item.active .page-link {
		background-color: var(--variant-bg) !important;
	}

	.scrolltop {
		background-color: var(--variant-bg) !important;
	}

	::-webkit-scrollbar {
		width: 10px;
		background-color: var(--variant-scrollbar) !important;
	}

	::-webkit-scrollbar-thumb {
		background-color: var(--variant-scrollbar-thumb-hover) !important;
	}

	::-webkit-scrollbar-thumb:hover {
		background-color: var(--variant-scrollbar-thumb-hover) !important;
	}


	.page-item.active .page-link {
		background-color: var(--variant-bg) !important;
	}




	.support-menu.card {
		background-color: var(--variant-support-menu) !important;
	}

	.header-fixed[data-zonely-sticky-header=on] .header {
		color: var(--bs-white) !important;

		.search-button {
			background-color: var(--variant-header-search-sticky) !important;
			color: var(--bs-white) !important;
			border: 0;
		}


		.zonelynav {
			color: var(--bs-white);
		}

		.navbar-zonelyshadow {
			box-shadow: inset 0 -3px var(--bs-white) !important;
		}

		.search-svg {
			color: var(--bs-white) !important;
		}
	}

	.cookiealert.show {
		color: var(--bs-black) !important;
	}

	.card,
	.drawer,
	.aside-secondary,
	.modal-content,
	.header {
		background-color: var(--variant-bg) !important;
		-webkit-backdrop-filter: blur(5px) !important;
		backdrop-filter: blur(5px) !important;
	}

	.header {
		.form-control.form-control-solid {
			background-color: var(--variant-header-search-input) !important;
			border-color: var(--variant-header-search-input) !important;
		}
	}

	.menu-sub-dropdown {
		background-color: var(--variant-body-bg) !important;
		-webkit-backdrop-filter: blur(10px) !important;
		backdrop-filter: blur(10px) !important;
	}

	.search-button {
		background-color: var(--variant-header-search) !important;
		color: var(--variant-header-search-color) !important;
	}

	.bg-white {
		background-color: var(--variant-bg) !important;
	}

	.drawer {
		background-color: var(--variant-drawer) !important;
		-webkit-backdrop-filter: blur(5px);
		backdrop-filter: blur(5px);

	}

	.drawer-overlay {
		-webkit-backdrop-filter: blur(2px);
		backdrop-filter: blur(2px);

	}

	.bg-gradient-default-footer {
		background: var(--variant-footer-product) !important;
		opacity: var(--bs-gradiant-default-footer-opacity) !important;
	}

	footer,
	.dmca {
		background: var(--variant-footer-bg) !important;
		-webkit-backdrop-filter: blur(5px) !important;
		backdrop-filter: blur(5px) !important;
	}
	.referanslogorenkdegisim2 {
		-webkit-filter: hue-rotate(0deg);
		filter: grayscale(100%);
	}

	.support-btn {
		position: fixed;
		bottom: 20px;
		left: 20px;
		background-color: var(--variant-support-button);
		-webkit-backdrop-filter: blur(2px);
		backdrop-filter: blur(2px);
		color: white;
		border-radius: 50%;
		width: 60px;
		height: 60px;
		display: flex;
		justify-content: center;
		align-items: center;
		font-size: 60px;
		cursor: pointer;
		transition: all 0.3s ease;
	}

	.support-btn:hover {
		background-color: var(--variant-support-button-hover) !important;
		color: var(--variant-support-button-color) !important;
	}

	.support-btn.active {
		background-color: var(--variant-support-button-active) !important;
		color: var(--variant-support-button-active-color) !important;
	}

	.support-btn.active:hover {
		background-color: var(--variant-support-button-active-hover);
		color: var(--variant-support-button-active-color) !important;
	}

	.support-menu {
		zoom: 86%;
		position: fixed;
		bottom: 90px;
		left: 20px;
		margin-bottom: 10px;
		width: 35 0px;
		border: 1px solid #ccc;
		box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
		display: none;
		flex-direction: column;
		padding: 20px;
		box-sizing: border-box;
	}

	.support-menu.active {
		display: flex;
		animation: slideUp 0.3s ease-out;
	}

	.close-btn {
		background: var(--variant-support-button-close);
		color: var(--variant-support-button-close-color);
		border: none;
		padding: 5px 10px;
		font-size: 16px;
		cursor: pointer;
		align-self: flex-end;
	}

	@keyframes slideUp {
		from {
			opacity: 0;
			transform: translateY(20px);
		}

		to {
			opacity: 1;
			transform: translateY(0);
		}
	}

	.pre-menu {
		position: fixed;
		bottom: 100px;
		left: 20px;
		background-color: var(--variant-support-pre-menu);
		color: var(--variant-support-pre-menu-color);
		padding: 10px 20px;
		display: flex;
		justify-content: space-between;
		align-items: center;
		width: 320px;
		box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
		-webkit-backdrop-filter: blur(2px);
		backdrop-filter: blur(2px);
		font-size: 14px;
	}

	.pre-menu .close-btn {
		background: transparent;
		border: none;
		color: white;
		font-size: 16px;
		cursor: pointer;
	}

	.ck-editor__editable_inline {
		min-height: 40px;
		max-height: 150px;
	}

	.ck {
		font-family: Poppins;
		zoom: 102%;
	}

	.ck.ck-toolbar,
	.ck.ck-editor__main>.ck-editor__editable:not(.ck-focused),
	.ck.ck-editor__editable.ck-focused:not(.ck-editor__nested-editable) {
		border: 0px;
	}

	.ck.ck-toolbar__items {
		justify-content: center;
	}

	.ck-editor__editable {
		background-color: var(--variant-support-editor) !important;
	}

	.ck-toolbar {
		background-color: var(--variant-support-editor-toolbar) !important;
		border-radius: 0 !important;
	}

	.ck-reset_all :not(.ck-reset_all-excluded *),
	.ck.ck-reset_all {
		color: var(--variant-support-editor-toolbar-color) !important;
		border-radius: 0 !important;
	}

	button.bukkitserver {
		text-align: center;
		font-weight: bolder;
		text-decoration: none;
		padding: 10px;
		border: 6px solid;
	}
	.tagify__dropdown {
		
		background-color: var(--variant-bg) !important;
		-webkit-backdrop-filter: blur(5px) !important;
	}
	.tagify__dropdown .tagify__dropdown__item {
		background-color: var(--variant-bg) !important;
		-webkit-backdrop-filter: blur(5px) !important;
	}
	.tagify__dropdown .tagify__dropdown__wrapper {
		background-color: var(--variant-bg) !important;
		-webkit-backdrop-filter: blur(5px) !important;
	}
</style>