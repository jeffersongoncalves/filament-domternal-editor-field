import esbuild from 'esbuild'

const isDev = process.argv.includes('--dev')

const builds = [
    {
        entryPoints: ['./resources/js/filament-domternal-editor-field.js'],
        outfile: './resources/dist/filament-domternal-editor-field.js',
        format: 'esm',
        platform: 'neutral',
        mainFields: ['module', 'main'],
        target: ['es2020'],
    },
    {
        entryPoints: ['./resources/css/index.css'],
        outfile: './resources/dist/filament-domternal-editor-field.css',
    },
]

for (const options of builds) {
    const context = await esbuild.context({
        ...options,
        bundle: true,
        minify: !isDev,
        sourcemap: isDev ? 'inline' : false,
        logLevel: 'info',
        define: { 'process.env.NODE_ENV': isDev ? `'development'` : `'production'` },
    })

    if (isDev) {
        await context.watch()
    } else {
        await context.rebuild()
        await context.dispose()
    }
}
