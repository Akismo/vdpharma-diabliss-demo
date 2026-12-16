import * as THREE from 'three';
import { GLTFLoader } from 'three/examples/jsm/loaders/GLTFLoader.js';
import { OrbitControls } from 'three/examples/jsm/controls/OrbitControls.js';

const prefersReducedMotion = () =>
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/**
 * Visionneuse 3D chargée uniquement sur demande, uniquement lorsque le
 * produit possède un modèle validé. En cas d'échec (fichier absent, WebGL
 * indisponible), la photo produit reste affichée.
 */
export function initViewer(root) {
    const stage = root.querySelector('[data-viewer-stage]');
    const modelUrl = root.dataset.model;
    const fallback = root.querySelector('[data-viewer-fallback]');
    const resetButton = root.querySelector('[data-viewer-reset]');
    const toggleButton = root.querySelector('[data-viewer-toggle]');
    const toggleLabel = root.querySelector('[data-viewer-toggle-label]');

    if (!stage || !modelUrl) {
        root.classList.add('viewer3d--fallback');
        return;
    }

    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    } catch (error) {
        root.classList.add('viewer3d--fallback');
        return;
    }

    root.classList.add('is-loading');

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(35, 1, 0.1, 100);
    camera.position.set(0, 0.35, 3.4);

    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.05;
    stage.appendChild(renderer.domElement);

    scene.add(new THREE.HemisphereLight(0xffffff, 0xd9e6f2, 1.25));

    const keyLight = new THREE.DirectionalLight(0xffffff, 2.1);
    keyLight.position.set(2.5, 3.5, 3);
    scene.add(keyLight);

    const rimLight = new THREE.DirectionalLight(0xbfd8ff, 1.1);
    rimLight.position.set(-2.5, 1, -2);
    scene.add(rimLight);

    const controls = new OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.dampingFactor = 0.08;
    controls.enablePan = false;
    controls.autoRotate = !prefersReducedMotion();
    controls.autoRotateSpeed = 0.9;
    controls.minDistance = 2;
    controls.maxDistance = 6;

    let frameId = null;
    let model = null;

    const loader = new GLTFLoader();

    const resize = () => {
        const { clientWidth, clientHeight } = stage;
        if (!clientWidth || !clientHeight) return;
        renderer.setSize(clientWidth, clientHeight, false);
        camera.aspect = clientWidth / clientHeight;
        camera.updateProjectionMatrix();
    };

    const animate = () => {
        frameId = requestAnimationFrame(animate);
        controls.update();
        renderer.render(scene, camera);
    };

    const observer = new ResizeObserver(resize);
    observer.observe(stage);

    loader.load(
        modelUrl,
        (gltf) => {
            model = gltf.scene;
            const box = new THREE.Box3().setFromObject(model);
            const size = box.getSize(new THREE.Vector3());
            const center = box.getCenter(new THREE.Vector3());

            model.position.sub(center);
            const maxDimension = Math.max(size.x, size.y, size.z) || 1;
            const scale = 1.9 / maxDimension;
            model.scale.setScalar(scale);

            scene.add(model);

            root.classList.remove('is-loading');
            fallback?.setAttribute('hidden', 'hidden');
            resize();
            animate();
        },
        undefined,
        () => {
            root.classList.remove('is-loading');
            root.classList.add('viewer3d--fallback');
            if (frameId) cancelAnimationFrame(frameId);
        }
    );

    resetButton?.addEventListener('click', () => {
        camera.position.set(0, 0.35, 3.4);
        controls.target.set(0, 0, 0);
        model?.rotation.set(0, 0, 0);
        controls.update();
    });

    toggleButton?.addEventListener('click', () => {
        controls.autoRotate = !controls.autoRotate;
        const paused = !controls.autoRotate;
        toggleButton.setAttribute('aria-pressed', String(paused));
        if (toggleLabel) toggleLabel.textContent = paused ? 'Lecture' : 'Pause';
    });

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            if (frameId) cancelAnimationFrame(frameId);
            frameId = null;
        } else if (!frameId) {
            animate();
        }
    });
}
