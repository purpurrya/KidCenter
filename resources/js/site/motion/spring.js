export function createSpring(initial = 0, options = {}) {
    const { stiffness = 170, damping = 13, mass = 1, precision = 0.001 } = options;
    let value = initial;
    let velocity = 0;
    let target = initial;
    return {
        get value() {
            return value;
        },
        get velocity() {
            return velocity;
        },
        get target() {
            return target;
        },
        get atRest() {
            return Math.abs(target - value) < precision && Math.abs(velocity) < precision;
        },
        setTarget(next) {
            target = next;
        },
        reset(next = initial) {
            value = target = next;
            velocity = 0;
        },
        advance(seconds) {
            const dt = Math.min(Math.max(seconds, 0), 0.04);
            const steps = Math.max(1, Math.ceil(dt / (1 / 120)));
            const h = dt / steps;
            for (let i = 0; i < steps; i++) {
                const acceleration = (stiffness * (target - value) - damping * velocity) / mass;
                velocity += acceleration * h;
                value += velocity * h;
            }
            if (Math.abs(target - value) < precision && Math.abs(velocity) < precision) {
                value = target;
                velocity = 0;
            }
            return value;
        },
    };
}
