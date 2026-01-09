import ControlsHook from './hooks/ui/controls-hook';
export default class extends $e.modules.ComponentBase {
	pages = {};

	getNamespace() {
		return 'kingdom-connect-theme';
	}

	defaultHooks() {
		return this.importHooks( { ControlsHook } );
	}
}

