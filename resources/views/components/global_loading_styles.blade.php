<style>
	#global-loading-overlay {
		position: fixed;
		inset: 0;
		z-index: 2147483000;
		display: flex;
		align-items: center;
		justify-content: center;
		background: rgba(245, 246, 251, .48);
		-webkit-backdrop-filter: blur(8px) saturate(1.12);
		backdrop-filter: blur(8px) saturate(1.12);
		opacity: 0;
		visibility: hidden;
		pointer-events: none;
		transition: opacity .18s ease, visibility .18s ease;
	}
	#global-loading-overlay.is-visible {
		opacity: 1;
		visibility: visible;
		pointer-events: auto;
	}
	.global-loading-content {
		display: flex;
		align-items: center;
		flex-direction: column;
		gap: 13px;
		color: #4a4690;
		font-family: 'Plus Jakarta Sans', sans-serif;
		font-size: 11px;
		font-weight: 700;
	}
	.global-loading-logo {
		position: relative;
		display: grid;
		width: 62px;
		height: 62px;
		place-items: center;
		border-radius: 16px;
		background: linear-gradient(135deg, #4a4690, #605ca8);
		box-shadow: 0 8px 22px rgba(74, 70, 144, .24);
		color: #fff;
		font-size: 25px;
		animation: global-loading-beat 1.25s ease-in-out infinite;
	}
	.global-loading-logo::after {
		position: absolute;
		inset: -7px;
		border: 1px solid rgba(96, 92, 168, .28);
		border-radius: 21px;
		content: '';
		animation: global-loading-ring 1.8s ease-out infinite;
	}
	.global-loading-label { color: #514d91; }
	@keyframes global-loading-beat {
		0%, 100% { transform: scale(1); }
		50% { transform: scale(1.08); }
	}
	@keyframes global-loading-ring {
		0% { opacity: .8; transform: scale(.94); }
		100% { opacity: 0; transform: scale(1.16); }
	}
	@media (prefers-reduced-motion: reduce) {
		#global-loading-overlay, .global-loading-logo, .global-loading-logo::after { animation: none; transition: none; }
	}
</style>