import { startStimulusApp } from '@symfony/stimulus-bundle';
import FileInputController from './controllers/file_input_controller.js';

const app = startStimulusApp();
app.register('file-input', FileInputController);
