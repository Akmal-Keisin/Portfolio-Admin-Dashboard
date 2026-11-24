<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import type { JSONContent } from '@tiptap/vue-3';
import { ArrowLeft, CheckCircle, Loader, TriangleAlert } from 'lucide-vue-next';
import { ref } from 'vue';
import { TipTap } from '@/components/article';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import {
    Field,
    FieldDescription,
    FieldGroup,
    FieldLabel,
    FieldSet,
} from '@/components/ui/field';
import { Input } from '@/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectLabel,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import AppLayout from '@/layouts/AppLayout.vue';
import articleRoute from '@/routes/article';
import type { Article } from '@/types/model/article';
import type { Category } from '@/types/model/category';
import type { Tag } from '@/types/model/tag';
import type { ArticleForm, ArticleFormErrors } from './types';

// Props
const props = defineProps<{
    errors?: ArticleFormErrors;
    article: Article;
    categories: Category[];
    tags: Tag[];
}>();

// Ref
const breadcrumbs = ref([
    {
        title: 'Article',
        href: articleRoute.index(),
    },
    {
        title: 'Edit',
        href: articleRoute.edit(props.article.slug),
    },
]);

// Form
const form = useForm<ArticleForm>({
    title: props.article.title,
    status: props.article.status,
    content: props.article.content,
    category: props.article.category.id,
    tags: props.article.tags.map((tag) => tag.id),
});

// Functions
const handleUpdateContent = (content: JSONContent) => {
    form.content = content;
};

const handleSubmit = () => {
    form.put(articleRoute.update(props.article.slug).url);
};
</script>

<template>
    <Head title="Edit Article" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <Card>
            <CardHeader>
                <CardTitle>Edit Article Form</CardTitle>
                <CardDescription>
                    Use this form to update the article details.
                </CardDescription>
            </CardHeader>
            <CardContent>
                <FieldSet>
                    <FieldGroup>
                        <Field>
                            <FieldLabel for="article-status">Publication status</FieldLabel>
                            <Select v-model="form.status">
                                <SelectTrigger id="article-status"><SelectValue /></SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="draft">Draft</SelectItem>
                                    <SelectItem value="published">Published</SelectItem>
                                    <SelectItem value="archived">Archived</SelectItem>
                                </SelectContent>
                            </Select>
                        </Field>
                        <!-- Article Name Field -->
                        <Field>
                            <FieldLabel>
                                Title
                                <span class="text-destructive">*</span>
                            </FieldLabel>
                            <Input
                                id="title"
                                :class="{
                                    'border-destructive outline-destructive':
                                        errors?.title,
                                }"
                                type="text"
                                name="title"
                                placeholder="e.g. What Is Going On With The Tech World?"
                                v-model="form.title"
                            />
                            <FieldDescription>
                                Your article title
                            </FieldDescription>

                            <!-- Article Name Error Message -->
                            <FieldDescription
                                v-if="errors?.title"
                                class="flex items-center gap-1 text-destructive"
                            >
                                <TriangleAlert :size="16" />
                                {{ errors?.title }}
                                Test
                            </FieldDescription>
                        </Field>

                        <!-- Content Field -->
                        <Field>
                            <FieldLabel>
                                Content
                                <span class="text-destructive"> * </span>
                            </FieldLabel>
                            <TipTap
                                :content="form.content"
                                @update:content="handleUpdateContent"
                            />
                            <FieldDescription>
                                Write your article here
                            </FieldDescription>
                            <!-- Description Error Message -->
                            <FieldDescription
                                v-if="errors?.content"
                                class="flex items-center gap-1 text-destructive"
                            >
                                <TriangleAlert :size="16" />
                                {{ errors?.content }}
                            </FieldDescription>
                        </Field>
                        <Field>
                            <FieldLabel>
                                Category
                                <span class="text-destructive">*</span>
                            </FieldLabel>
                            <Select v-model="form.category">
                                <SelectTrigger>
                                    <SelectValue
                                        placeholder="Select a category"
                                    />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectLabel>Categories</SelectLabel>
                                    <template
                                        v-for="category in categories"
                                        :key="category.id"
                                    >
                                        <SelectItem :value="category.id">
                                            {{ category.name }}
                                        </SelectItem>
                                    </template>
                                </SelectContent>
                            </Select>
                        </Field>
                        <Field>
                            <FieldLabel> Tags </FieldLabel>
                            <Select multiple v-model="form.tags">
                                <SelectTrigger>
                                    <SelectValue placeholder="Select tags" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectLabel>Tags</SelectLabel>
                                    <template v-for="tag in tags" :key="tag.id">
                                        <SelectItem :value="tag.id">
                                            {{ tag.name }}
                                        </SelectItem>
                                    </template>
                                </SelectContent>
                            </Select>
                        </Field>
                    </FieldGroup>
                </FieldSet>
            </CardContent>
            <CardFooter
                class="flex items-center justify-end gap-2 space-y-2 border-t-2 p-4"
            >
                <Button as-child variant="secondary" class="m-0">
                    <Link :href="articleRoute.index()"><ArrowLeft /> Back</Link>
                </Button>
                <Button
                    variant="default"
                    :disabled="
                        form.processing ||
                        !form.title ||
                        !form.content ||
                        !form.category
                    "
                    @click="handleSubmit"
                >
                    <Loader v-if="form.processing" class="animate-spin" />
                    <CheckCircle v-else />
                    {{ form.status === 'published' && article.status !== 'published' ? 'Publish article' : 'Save changes' }}
                </Button>
            </CardFooter>
        </Card>
    </AppLayout>
</template>
