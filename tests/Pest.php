<?php

/*
 * Tests in tests/Resources call a live Ollama server with the llama3.1 model.
 * Exclude them with --exclude-group=integration when no server is available.
 */
pest()->group('integration')->in('Resources');
