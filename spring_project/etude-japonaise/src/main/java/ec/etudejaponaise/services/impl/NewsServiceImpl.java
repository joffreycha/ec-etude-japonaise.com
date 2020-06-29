package ec.etudejaponaise.services.impl;

import java.util.Optional;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.data.domain.Page;
import org.springframework.data.domain.PageRequest;
import org.springframework.data.domain.Sort;
import org.springframework.stereotype.Service;

import ec.etudejaponaise.models.News;
import ec.etudejaponaise.repositories.NewsRepository;
import ec.etudejaponaise.services.NewService;

@Service
public class NewsServiceImpl implements NewService {

	@Autowired private NewsRepository newsRepository;

	@Override
	public News save(News n) {
		return this.newsRepository.save(n);
	}
	
	@Override
	public Page<News> findPartial(int page) {
		return this.newsRepository.findAll(PageRequest.of(page, 10, Sort.by(Sort.Direction.DESC, "date")));
	}

	@Override
	public News findById(Long id) {
		 Optional<News> optN = this.newsRepository.findById(id);
		 if (!optN.isPresent())
		 {
			 System.out.println("opt null");
			 throw new ec.etudejaponaise.exceptions.NotFoundException(id, News.class.getSimpleName());
		 }
				 
		 return optN.get();
	}

	@Override
	public News update(News n) {
		return this.newsRepository.save(n);
	}

	@Override
	public void deleteById(Long id) {
		News n = this.findById(id);
		this.newsRepository.delete(n);
	}

	
	
}
